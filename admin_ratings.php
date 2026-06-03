<?php
session_start();
include 'db.php';

// Optional: protect this page for admins only
// if(!isset($_SESSION['admin_id'])){ header("Location: login.php"); exit(); }

$sql = "
SELECT
    p.id          AS product_id,
    p.name        AS product_name,
    COUNT(r.id)                    AS total_ratings,
    COALESCE(ROUND(AVG(r.rating),1), 0) AS average_rating
FROM products p
LEFT JOIN ratings r ON r.product_id = p.id
GROUP BY p.id, p.name
ORDER BY total_ratings DESC, average_rating DESC
";

$result = $conn->query($sql);
if(!$result){
    die("SQL ERROR: " . $conn->error);
}

$rows = [];
while($row = $result->fetch_assoc()){
    $rows[] = $row;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin — Product Ratings</title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
    --bg: #f5f6f8;
    --card: #ffffff;
    --text: #111827;
    --muted: #6b7280;
    --border: #e5e7eb;
    --accent: #111827;
    --yellow: #f59e0b;
    --green: #22c55e;
    --radius: 14px;
    --shadow: 0 2px 14px rgba(0,0,0,0.07);
}

body {
    background: var(--bg);
    font-family: 'DM Sans', sans-serif;
    color: var(--text);
    min-height: 100vh;
}

.container {
    max-width: 900px;
    margin: 0 auto;
    padding: 32px 16px;
}

/* HEADER */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 24px;
    flex-wrap: wrap;
    gap: 12px;
}

.page-title {
    font-family: 'DM Serif Display', serif;
    font-size: 26px;
    color: var(--text);
}

.back {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 14px;
    background: var(--accent);
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    font-weight: 600;
    transition: opacity .2s;
}
.back:hover { opacity: .85; }

/* STATS ROW */
.stats {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 12px;
    margin-bottom: 24px;
}

.stat-card {
    background: var(--card);
    border-radius: var(--radius);
    padding: 18px 20px;
    box-shadow: var(--shadow);
    text-align: center;
}

.stat-card .val {
    font-family: 'DM Serif Display', serif;
    font-size: 28px;
    color: var(--text);
}

.stat-card .lbl {
    font-size: 12px;
    color: var(--muted);
    margin-top: 4px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: .5px;
}

/* TABLE CARD */
.table-card {
    background: var(--card);
    border-radius: var(--radius);
    box-shadow: var(--shadow);
    overflow: hidden;
}

/* SEARCH BAR */
.search-wrap {
    padding: 16px 20px;
    border-bottom: 1px solid var(--border);
}

.search-wrap input {
    width: 100%;
    padding: 10px 14px;
    border: 1.5px solid var(--border);
    border-radius: 8px;
    font-family: inherit;
    font-size: 14px;
    outline: none;
    transition: border-color .2s;
}
.search-wrap input:focus { border-color: #a3a3a3; }

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

thead {
    background: var(--accent);
    color: #fff;
}

thead th {
    padding: 13px 16px;
    text-align: left;
    font-size: 13px;
    font-weight: 600;
    letter-spacing: .5px;
    text-transform: uppercase;
}

tbody tr {
    border-bottom: 1px solid var(--border);
    transition: background .15s;
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover { background: #f9fafb; }

tbody td {
    padding: 13px 16px;
    font-size: 14px;
    vertical-align: middle;
}

/* ID BADGE */
.id-badge {
    display: inline-block;
    background: #f3f4f6;
    color: var(--muted);
    font-size: 12px;
    font-weight: 700;
    padding: 3px 8px;
    border-radius: 6px;
}

/* PRODUCT NAME LINK */
.product-link {
    color: var(--text);
    text-decoration: none;
    font-weight: 600;
}
.product-link:hover { text-decoration: underline; }

/* STARS */
.stars {
    color: var(--yellow);
    font-size: 15px;
    letter-spacing: 1px;
}

.rating-val {
    font-weight: 700;
    color: var(--text);
    font-size: 14px;
}

.no-rating {
    color: #d1d5db;
    font-size: 13px;
    font-style: italic;
}

/* COUNT BADGE */
.count-badge {
    display: inline-block;
    padding: 3px 10px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
}

.count-high   { background: #dcfce7; color: #15803d; }
.count-medium { background: #fef9c3; color: #92400e; }
.count-low    { background: #f3f4f6; color: #6b7280; }

/* NO DATA */
.no-data {
    text-align: center;
    padding: 32px;
    color: var(--muted);
    font-size: 14px;
}

/* RESPONSIVE */
@media(max-width:600px){
    .stats { grid-template-columns: 1fr 1fr; }
    thead th:nth-child(1) { display: none; }
    tbody td:nth-child(1) { display: none; }
}
</style>
</head>
<body>

<div class="container">

    <!-- HEADER -->
    <div class="page-header">
        <h1 class="page-title">⭐ Product Ratings</h1>
        <a href="admin_dashboard.php" class="back">← Dashboard</a>
    </div>

    <!-- STATS -->
    <?php
        $total_products = count($rows);
        $rated = array_filter($rows, fn($r) => $r['total_ratings'] > 0);
        $total_votes = array_sum(array_column($rows, 'total_ratings'));
        $avg_all = $total_votes > 0
            ? round(array_sum(array_column($rated, 'average_rating')) / count($rated), 1)
            : 0;
    ?>
    <div class="stats">
        <div class="stat-card">
            <div class="val"><?= $total_products ?></div>
            <div class="lbl">Total Products</div>
        </div>
        <div class="stat-card">
            <div class="val"><?= $total_votes ?></div>
            <div class="lbl">Total Ratings</div>
        </div>
        <div class="stat-card">
            <div class="val"><?= $avg_all ?></div>
            <div class="lbl">Overall Avg</div>
        </div>
    </div>

    <!-- TABLE -->
    <div class="table-card">

        <div class="search-wrap">
            <input type="text" id="searchInput" placeholder="🔍 Search product name...">
        </div>

        <table id="ratingsTable">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Product</th>
                    <th>Rating</th>
                    <th>Total Ratings</th>
                </tr>
            </thead>
            <tbody>
                <?php if(count($rows) > 0): ?>

                    <?php foreach($rows as $row): ?>
                    <tr>
                        <td>
                            <span class="id-badge">#<?= $row['product_id'] ?></span>
                        </td>
                        <td>
                            <a href="product_view.php?id=<?= $row['product_id'] ?>" class="product-link">
                                <?= htmlspecialchars($row['product_name']) ?>
                            </a>
                        </td>
                        <td>
                            <?php if($row['total_ratings'] > 0): ?>
                                <?php
                                    $stars = round($row['average_rating']);
                                    echo '<span class="stars">' . str_repeat('★', $stars) . str_repeat('☆', 5 - $stars) . '</span> ';
                                ?>
                                <span class="rating-val"><?= $row['average_rating'] ?>/5</span>
                            <?php else: ?>
                                <span class="no-rating">No ratings yet</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <?php
                                $cnt = (int)$row['total_ratings'];
                                $cls = $cnt >= 10 ? 'count-high' : ($cnt >= 3 ? 'count-medium' : 'count-low');
                            ?>
                            <span class="count-badge <?= $cls ?>">
                                <?= $cnt ?> vote<?= $cnt != 1 ? 's' : '' ?>
                            </span>
                        </td>
                    </tr>
                    <?php endforeach; ?>

                <?php else: ?>
                    <tr>
                        <td colspan="4" class="no-data">No products found.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<script>
// Live search
document.getElementById('searchInput').addEventListener('input', function(){
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('#ratingsTable tbody tr');
    rows.forEach(row => {
        const name = row.cells[1]?.textContent.toLowerCase() ?? '';
        row.style.display = name.includes(q) ? '' : 'none';
    });
});
</script>

</body>
</html>