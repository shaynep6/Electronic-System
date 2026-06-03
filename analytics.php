<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Electronics Analytics</title>

    <!-- CHART JS -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: #fff;
            padding: 30px;
            text-align: center;
        }

        h1 {
            color: #38bdf8;
            margin-bottom: 20px;
        }

        /* NAV BUTTON */
        .nav-buttons {
            margin-bottom: 20px;
        }

        .btn {
            display: inline-block;
            padding: 10px 20px;
            background: #38bdf8;
            color: black;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            margin: 5px;
        }

        .btn:hover {
            background: #0ea5e9;
        }

        /* CARDS */
        .cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
        }

        .card h2 {
            color: #38bdf8;
            margin-bottom: 10px;
        }

        .value {
            font-size: 1.8rem;
            font-weight: bold;
        }

        canvas {
            background: #1e293b;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<!-- NAVIGATION -->
<div class="nav-buttons">
    <a href="dashboard.php" class="btn">🏠 Back to Home</a>
</div>

<h1>📊 Electronics Analytics</h1>

<?php
// TOTAL PRODUCTS
$totalProducts = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

// TOTAL STOCK
$totalStock = $conn->query("SELECT SUM(quantity) as total FROM products")->fetch_assoc()['total'];

// TOTAL VALUE
$totalValue = $conn->query("SELECT SUM(price * quantity) as total FROM products")->fetch_assoc()['total'];

// CATEGORY DATA
$catQuery = $conn->query("
    SELECT categories.name, COUNT(products.id) as count
    FROM products
    JOIN categories ON products.category_id = categories.id
    GROUP BY categories.name
");

$labels = [];
$data = [];

while($row = $catQuery->fetch_assoc()){
    $labels[] = $row['name'];
    $data[] = $row['count'];
}
?>

<!-- CARDS -->
<div class="cards">
    <div class="card">
        <h2>Total Products</h2>
        <div class="value"><?php echo $totalProducts; ?></div>
    </div>

    <div class="card">
        <h2>Total Stock</h2>
        <div class="value"><?php echo $totalStock; ?></div>
    </div>

    <div class="card">
        <h2>Total Value</h2>
        <div class="value">₱ <?php echo number_format($totalValue,2); ?></div>
    </div>
</div>

<!-- CHART -->
<canvas id="myChart"></canvas>

<script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo json_encode($labels); ?>,
        datasets: [{
            label: 'Products per Category',
            data: <?php echo json_encode($data); ?>,
            backgroundColor: '#38bdf8'
        }]
    },
    options: {
        plugins: {
            legend: {
                labels: { color: 'white' }
            }
        },
        scales: {
            x: {
                ticks: { color: 'white' }
            },
            y: {
                ticks: { color: 'white' }
            }
        }
    }
});
</script>

</body>
</html>