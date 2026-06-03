<?php
include 'db.php';
session_start();
if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// REPLY
if(isset($_POST['reply'])){
    $comment_id = (int)$_POST['comment_id'];
    $reply      = $_POST['reply_msg'];
    $admin_id   = $_SESSION['admin_id'];
    $stmt = $conn->prepare("INSERT INTO replies(comment_id, admin_id, reply) VALUES(?,?,?)");
    $stmt->bind_param("iis", $comment_id, $admin_id, $reply);
    $stmt->execute();
    header("Location: admin_dashboard.php#feedback");
    exit;
}

// Analytics
$total_sales    = $conn->query("SELECT SUM(total) as total FROM sales")->fetch_assoc()['total'] ?? 0;
$total_products = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'] ?? 0;
$total_users    = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'] ?? 0;

// Fast moving
$fast = $conn->query("
    SELECT p.name, SUM(s.quantity) as sold
    FROM sales s
    JOIN products p ON s.product_id=p.id
    GROUP BY p.id
    ORDER BY sold DESC
    LIMIT 5
");

// Sales per product
$sales_products = $conn->query("
    SELECT p.id, p.name, SUM(s.quantity) as sold_qty, SUM(s.total) as total_sales
    FROM products p
    LEFT JOIN sales s ON s.product_id=p.id
    GROUP BY p.id
");

// Feedback
$feedbacks = $conn->query("
    SELECT c.*, u.username, r.reply
    FROM comments c
    JOIN users u ON c.user_id=u.id
    LEFT JOIN replies r ON r.comment_id = c.id
    ORDER BY c.created_at DESC
    LIMIT 20
");

// Monthly Sales
$monthly_sales = [];
$res = $conn->query("SELECT MONTH(created_at) as month, SUM(total) as total FROM sales GROUP BY MONTH(created_at)");
while($row = $res->fetch_assoc()) $monthly_sales[$row['month']] = $row['total'];

// Categories
$category_sales = [];
$res = $conn->query("
    SELECT c.name, SUM(s.quantity) as sold
    FROM sales s
    JOIN products p ON s.product_id=p.id
    JOIN categories c ON p.category_id=c.id
    GROUP BY c.id
");
while($row = $res->fetch_assoc()) $category_sales[$row['name']] = $row['sold'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@600;700;800&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
/* ============================================================
   RESET & ROOT
============================================================ */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg:        #080c14;
    --surface:   #0e1520;
    --surface2:  #131d2e;
    --border:    rgba(255,255,255,0.07);
    --text:      #e2e8f0;
    --muted:     #64748b;
    --cyan:      #22d3ee;
    --cyan-dim:  rgba(34,211,238,0.12);
    --cyan-glow: rgba(34,211,238,0.35);
    --green:     #4ade80;
    --yellow:    #facc15;
    --red:       #f87171;
    --purple:    #a78bfa;
    --radius:    14px;
    --radius-sm: 8px;
}

html { scroll-behavior: smooth; }

body {
    background: var(--bg);
    color: var(--text);
    font-family: 'Outfit', sans-serif;
    font-weight: 400;
    min-height: 100vh;
    overflow-x: hidden;
}

/* GRID BACKGROUND */
body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
        linear-gradient(rgba(34,211,238,0.03) 1px, transparent 1px),
        linear-gradient(90deg, rgba(34,211,238,0.03) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    z-index: 0;
}

/* ============================================================
   LAYOUT
============================================================ */
.shell {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 220px 1fr;
    min-height: 100vh;
}

/* ============================================================
   SIDEBAR
============================================================ */
.sidebar {
    background: var(--surface);
    border-right: 1px solid var(--border);
    padding: 28px 0;
    position: sticky;
    top: 0;
    height: 100vh;
    display: flex;
    flex-direction: column;
}

.sidebar-logo {
    padding: 0 24px 28px;
    border-bottom: 1px solid var(--border);
    margin-bottom: 20px;
}

.sidebar-logo .brand {
    font-family: 'Syne', sans-serif;
    font-size: 18px;
    font-weight: 800;
    color: var(--cyan);
    letter-spacing: .5px;
}

.sidebar-logo .sub {
    font-size: 11px;
    color: var(--muted);
    margin-top: 2px;
    font-weight: 500;
}

.nav-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 1.5px;
    text-transform: uppercase;
    color: var(--muted);
    padding: 0 24px;
    margin-bottom: 6px;
    margin-top: 16px;
}

.nav-link {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 24px;
    color: var(--muted);
    text-decoration: none;
    font-size: 14px;
    font-weight: 500;
    transition: all .2s;
    border-left: 3px solid transparent;
}

.nav-link:hover,
.nav-link.active {
    color: var(--text);
    background: var(--cyan-dim);
    border-left-color: var(--cyan);
}

.nav-link .icon { font-size: 16px; width: 20px; text-align: center; }

.sidebar-bottom {
    margin-top: auto;
    padding: 20px 24px 0;
    border-top: 1px solid var(--border);
}

.admin-chip {
    display: flex;
    align-items: center;
    gap: 10px;
}

.admin-avatar {
    width: 36px;
    height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--cyan), #818cf8);
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 800;
    color: #fff;
    flex-shrink: 0;
}

.admin-info .name { font-size: 13px; font-weight: 600; color: var(--text); }
.admin-info .role { font-size: 11px; color: var(--muted); }

/* ============================================================
   MAIN CONTENT
============================================================ */
.main {
    padding: 32px 36px;
    overflow-y: auto;
}

/* PAGE HEADER */
.page-header {
    display: flex;
    align-items: flex-end;
    justify-content: space-between;
    margin-bottom: 32px;
    flex-wrap: wrap;
    gap: 12px;
}

.page-header h1 {
    font-family: 'Syne', sans-serif;
    font-size: 28px;
    font-weight: 800;
    color: var(--text);
    line-height: 1;
}

.page-header .date-badge {
    font-size: 13px;
    color: var(--muted);
    background: var(--surface2);
    padding: 6px 14px;
    border-radius: 999px;
    border: 1px solid var(--border);
}

/* ============================================================
   STATS CARDS
============================================================ */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 16px;
    margin-bottom: 32px;
}

.stat-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 22px 24px;
    position: relative;
    overflow: hidden;
    transition: border-color .3s, transform .2s;
}

.stat-card:hover {
    border-color: rgba(34,211,238,0.3);
    transform: translateY(-2px);
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 2px;
}

.stat-card.cyan::before  { background: linear-gradient(90deg, var(--cyan), transparent); }
.stat-card.green::before { background: linear-gradient(90deg, var(--green), transparent); }
.stat-card.purple::before{ background: linear-gradient(90deg, var(--purple), transparent); }

.stat-icon {
    font-size: 26px;
    margin-bottom: 12px;
    opacity: .85;
}

.stat-label {
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    color: var(--muted);
    margin-bottom: 6px;
}

.stat-value {
    font-family: 'Syne', sans-serif;
    font-size: 26px;
    font-weight: 700;
    color: var(--text);
    line-height: 1;
}

/* ============================================================
   SECTION TITLES
============================================================ */
.section-head {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 16px;
    margin-top: 36px;
}

.section-head h2 {
    font-family: 'Syne', sans-serif;
    font-size: 17px;
    font-weight: 700;
    color: var(--text);
}

.section-head .pill {
    font-size: 11px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
    background: var(--cyan-dim);
    color: var(--cyan);
    border: 1px solid rgba(34,211,238,0.2);
}

/* ============================================================
   TABLES
============================================================ */
.table-wrap {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    overflow: hidden;
    margin-bottom: 8px;
}

table {
    width: 100%;
    border-collapse: collapse;
}

thead tr {
    background: var(--surface2);
    border-bottom: 1px solid var(--border);
}

thead th {
    padding: 12px 16px;
    text-align: left;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .8px;
    color: var(--muted);
}

tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}

tbody tr:last-child { border-bottom: none; }
tbody tr:hover { background: rgba(255,255,255,0.02); }

tbody td {
    padding: 12px 16px;
    font-size: 14px;
    color: var(--text);
    vertical-align: middle;
}

.rank-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 24px;
    height: 24px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    background: var(--surface2);
    color: var(--muted);
}

.rank-badge.top { background: rgba(250,204,21,0.15); color: var(--yellow); }

.qty-chip {
    display: inline-block;
    background: var(--cyan-dim);
    color: var(--cyan);
    font-size: 12px;
    font-weight: 600;
    padding: 3px 10px;
    border-radius: 999px;
    border: 1px solid rgba(34,211,238,0.2);
}

.money {
    font-family: 'Syne', sans-serif;
    font-weight: 600;
    color: var(--green);
    font-size: 13px;
}

/* ============================================================
   CHARTS
============================================================ */
.charts-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 16px;
    margin-top: 8px;
}

.chart-card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 20px 24px;
}

.chart-card h3 {
    font-family: 'Syne', sans-serif;
    font-size: 14px;
    font-weight: 700;
    color: var(--text);
    margin-bottom: 16px;
}

/* ============================================================
   FEEDBACK
============================================================ */
.feedback-list {
    display: flex;
    flex-direction: column;
    gap: 12px;
    margin-top: 4px;
}

.feedback-item {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: var(--radius);
    padding: 16px 18px;
    transition: border-color .2s;
}

.feedback-item:hover { border-color: rgba(34,211,238,0.2); }

.fb-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 8px;
    flex-wrap: wrap;
    gap: 8px;
}

.fb-user {
    display: flex;
    align-items: center;
    gap: 8px;
}

.fb-avatar {
    width: 30px;
    height: 30px;
    border-radius: 50%;
    background: linear-gradient(135deg, #818cf8, var(--cyan));
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 700;
    color: #fff;
    font-family: 'Syne', sans-serif;
    flex-shrink: 0;
}

.fb-username { font-size: 13px; font-weight: 600; color: var(--text); }
.fb-date     { font-size: 11px; color: var(--muted); }
.fb-message  { font-size: 14px; color: #94a3b8; line-height: 1.55; margin-bottom: 12px; }

.fb-reply-box {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 8px;
    padding: 10px 14px;
    margin-bottom: 12px;
    font-size: 13px;
    color: var(--cyan);
    display: flex;
    align-items: flex-start;
    gap: 8px;
}

.fb-reply-box::before { content: '↩'; opacity: .6; flex-shrink: 0; }

.reply-form {
    display: flex;
    gap: 8px;
}

.reply-form input {
    flex: 1;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: var(--radius-sm);
    padding: 9px 13px;
    color: var(--text);
    font-family: 'Outfit', sans-serif;
    font-size: 13px;
    outline: none;
    transition: border-color .2s;
}

.reply-form input:focus { border-color: rgba(34,211,238,0.4); }
.reply-form input::placeholder { color: var(--muted); }

.reply-form button {
    padding: 9px 18px;
    background: var(--cyan);
    color: #080c14;
    border: none;
    border-radius: var(--radius-sm);
    font-family: 'Outfit', sans-serif;
    font-size: 13px;
    font-weight: 700;
    cursor: pointer;
    transition: opacity .2s;
    white-space: nowrap;
}

.reply-form button:hover { opacity: .85; }

/* ============================================================
   SCROLLBAR
============================================================ */
::-webkit-scrollbar { width: 6px; height: 6px; }
::-webkit-scrollbar-track { background: transparent; }
::-webkit-scrollbar-thumb { background: #1e293b; border-radius: 4px; }
::-webkit-scrollbar-thumb:hover { background: #334155; }

/* ============================================================
   RESPONSIVE
============================================================ */
@media(max-width:900px){
    .shell { grid-template-columns: 1fr; }
    .sidebar { display:none; }
    .main { padding: 20px 16px; }
    .stats-grid { grid-template-columns: 1fr 1fr; }
    .charts-grid { grid-template-columns: 1fr; }
}

@media(max-width:500px){
    .stats-grid { grid-template-columns: 1fr; }
}

/* FADE IN */
@keyframes fadeUp {
    from { opacity:0; transform:translateY(16px); }
    to   { opacity:1; transform:translateY(0); }
}
.stat-card  { animation: fadeUp .4s ease both; }
.stat-card:nth-child(1){ animation-delay:.05s; }
.stat-card:nth-child(2){ animation-delay:.1s;  }
.stat-card:nth-child(3){ animation-delay:.15s; }
</style>
</head>
<body>

<div class="shell">

    <!-- ===== SIDEBAR ===== -->
    <aside class="sidebar">
        <div class="sidebar-logo">
            <div class="brand">⚡E Admin</div>
            <div class="sub">Electronics Inventory</div>
        </div>

        <span class="nav-label">Main</span>
        <a href="admin_dashboard.php" class="nav-link active">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="admin_products.php" class="nav-link">
            <span class="icon">📦</span> Products
        </a>
        <a href="admin_ratings.php" class="nav-link">
            <span class="icon">⭐</span> Ratings
        </a>
        <a href="pos1.php" class="nav-link">
            <span class="icon">🖥️</span> POS
        </a>

        <span class="nav-label">Account</span>
        <a href="admin_logout.php" class="nav-link">
            <span class="icon">🚪</span> Logout
        </a>

        <div class="sidebar-bottom">
            <div class="admin-chip">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_name'], 0, 1)); ?>
                </div>
                <div class="admin-info">
                    <div class="name"><?php echo htmlspecialchars($_SESSION['admin_name']); ?></div>
                    <div class="role">Administrator</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ===== MAIN ===== -->
    <main class="main">

        <!-- PAGE HEADER -->
        <div class="page-header">
            <h1>Dashboard</h1>
            <span class="date-badge">
                <?php echo date('l, F j Y'); ?>
            </span>
        </div>

        <!-- STATS -->
        <div class="stats-grid">
            <div class="stat-card cyan">
                <div class="stat-icon">💰</div>
                <div class="stat-label">Total Revenue</div>
                <div class="stat-value">₱<?php echo number_format($total_sales, 2); ?></div>
            </div>
            <div class="stat-card green">
                <div class="stat-icon">📦</div>
                <div class="stat-label">Total Products</div>
                <div class="stat-value"><?php echo $total_products; ?></div>
            </div>
            <div class="stat-card purple">
                <div class="stat-icon">👥</div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value"><?php echo $total_users; ?></div>
            </div>
        </div>

        <!-- CHARTS -->
        <div class="section-head" style="margin-top:8px;">
            <h2>Sales Analytics</h2>
        </div>
        <div class="charts-grid">
            <div class="chart-card">
                <h3>📈 Monthly Sales</h3>
                <canvas id="monthlySalesChart" height="200"></canvas>
            </div>
            <div class="chart-card">
                <h3>🥧 Top Categories</h3>
                <canvas id="categoryChart" height="200"></canvas>
            </div>
        </div>

        <!-- FAST MOVING -->
        <div class="section-head">
            <h2>Fast Moving Products</h2>
            <span class="pill">Top 5</span>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Product Name</th>
                        <th>Units Sold</th>
                    </tr>
                </thead>
                <tbody>
                <?php
                $rank = 1;
                while($f = $fast->fetch_assoc()):
                ?>
                <tr>
                    <td>
                        <span class="rank-badge <?php echo $rank <= 3 ? 'top' : ''; ?>">
                            <?php echo $rank++; ?>
                        </span>
                    </td>
                    <td><?php echo htmlspecialchars($f['name']); ?></td>
                    <td><span class="qty-chip"><?php echo number_format($f['sold']); ?> units</span></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- SALES OVERVIEW -->
        <div class="section-head">
            <h2>Sales Overview per Product</h2>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Product</th>
                        <th>Qty Sold</th>
                        <th>Total Sales</th>
                    </tr>
                </thead>
                <tbody>
                <?php while($p = $sales_products->fetch_assoc()): ?>
                <tr>
                    <td><?php echo htmlspecialchars($p['name']); ?></td>
                    <td><?php echo number_format($p['sold_qty'] ?? 0); ?></td>
                    <td class="money">₱<?php echo number_format($p['total_sales'] ?? 0, 2); ?></td>
                </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- FEEDBACK -->
        <div class="section-head" id="feedback">
            <h2>Feedback & Messages</h2>
        </div>

        <div class="feedback-list">
        <?php while($c = $feedbacks->fetch_assoc()): ?>

            <div class="feedback-item">
                <div class="fb-top">
                    <div class="fb-user">
                        <div class="fb-avatar">
                            <?php echo strtoupper(substr($c['username'], 0, 1)); ?>
                        </div>
                        <span class="fb-username"><?php echo htmlspecialchars($c['username']); ?></span>
                    </div>
                    <span class="fb-date"><?php echo htmlspecialchars($c['created_at']); ?></span>
                </div>

                <p class="fb-message"><?php echo nl2br(htmlspecialchars($c['message'])); ?></p>

                <?php if(!empty($c['reply'])): ?>
                    <div class="fb-reply-box">
                        <?php echo htmlspecialchars($c['reply']); ?>
                    </div>
                <?php endif; ?>

                <?php if(empty($c['reply'])): ?>
                <form class="reply-form" method="POST">
                    <input type="hidden" name="comment_id" value="<?php echo $c['id']; ?>">
                    <input type="text" name="reply_msg" placeholder="Write a reply..." required>
                    <button type="submit" name="reply" value="1">Send ↩</button>
                </form>
                <?php endif; ?>
            </div>

        <?php endwhile; ?>
        </div>

    </main>
</div>

<!-- ============================================================
     CHARTS
============================================================ -->
<script>
const chartDefaults = {
    color: '#64748b',
    font: { family: 'Outfit', size: 12 }
};
Chart.defaults.color = chartDefaults.color;
Chart.defaults.font  = chartDefaults.font;

// Monthly Sales
const monthlySales = <?php echo json_encode(array_values($monthly_sales)); ?>;
const months = <?php echo json_encode(array_map(function($m){ return date('M', mktime(0,0,0,$m,1)); }, array_keys($monthly_sales))); ?>;

new Chart(document.getElementById('monthlySalesChart'), {
    type: 'line',
    data: {
        labels: months,
        datasets: [{
            label: 'Sales (₱)',
            data: monthlySales,
            backgroundColor: 'rgba(34,211,238,0.08)',
            borderColor: '#22d3ee',
            borderWidth: 2,
            pointBackgroundColor: '#22d3ee',
            pointRadius: 4,
            pointHoverRadius: 6,
            tension: 0.4,
            fill: true
        }]
    },
    options: {
        responsive: true,
        plugins: { legend: { display: false } },
        scales: {
            x: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' } },
            y: { grid: { color: 'rgba(255,255,255,0.04)' }, ticks: { color: '#64748b' }, beginAtZero: true }
        }
    }
});

// Category Pie
const catLabels = <?php echo json_encode(array_keys($category_sales)); ?>;
const catData   = <?php echo json_encode(array_values($category_sales)); ?>;

new Chart(document.getElementById('categoryChart'), {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{
            data: catData,
            backgroundColor: ['#22d3ee','#4ade80','#facc15','#a78bfa','#f87171','#fb923c','#38bdf8'],
            borderWidth: 0,
            hoverOffset: 6
        }]
    },
    options: {
        responsive: true,
        cutout: '60%',
        plugins: {
            legend: {
                position: 'bottom',
                labels: { padding: 16, boxWidth: 12, color: '#94a3b8', font: { size: 12 } }
            }
        }
    }
});
</script>

</body>
</html>