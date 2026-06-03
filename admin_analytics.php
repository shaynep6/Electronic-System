<?php
include 'db.php';
session_start();
if(!isset($_SESSION['admin_id'])){ header("Location: admin_login.php"); exit; }

// Total Sales
$total_sales = $conn->query("SELECT SUM(total_price) AS total FROM sales")->fetch_assoc()['total'] ?? 0;

// Fast-moving products (top 5 by sold quantity)
$fast_products = $conn->query("
    SELECT p.name, SUM(s.quantity) AS sold_qty
    FROM sales s
    JOIN products p ON s.product_id=p.id
    GROUP BY s.product_id
    ORDER BY sold_qty DESC
    LIMIT 5
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Analytics / Fast-Moving</title>
<style>
body{font-family:Arial;background:#0f172a;color:#fff;padding:20px;text-align:center;}
table{width:80%;margin:auto;border-collapse:collapse;margin-top:20px;}
th,td{padding:10px;border:1px solid #334155;text-align:center;}
th{background:#38bdf8;color:black;}
</style>
</head>
<body>
<h1>Analytics & Fast-Moving Products</h1>
<a href="admin_dashboard.php">⬅ Back to Dashboard</a>
<h2>Total Sales: ₱<?php echo number_format($total_sales,2); ?></h2>

<h2>Top 5 Fast-Moving Products</h2>
<table>
<tr><th>Product Name</th><th>Quantity Sold</th></tr>
<?php while($p=$fast_products->fetch_assoc()){
    echo "<tr><td>{$p['name']}</td><td>{$p['sold_qty']}</td></tr>";
} ?>
</table>
</body>
</html>