<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Fast Moving Products</title>
    <style>
        body { font-family: Arial; background:#0f172a; color:#fff; text-align:center; padding:30px;}
        h1 { color:#38bdf8;}
        table { width:80%; margin:20px auto; border-collapse: collapse; background:#1e293b;}
        th, td { padding:12px; border-bottom:1px solid #334155; color:#fff;}
        th { background:#38bdf8; color:black;}
        .btn {padding:10px 20px;background:#38bdf8;color:black;border-radius:8px;text-decoration:none;font-weight:bold;}
    </style>
</head>
<body>

<a href="analytics.php" class="btn">⬅ Back to Analytics</a>
<h1>🔥 Fast Moving Products</h1>

<table>
    <tr>
        <th>Product</th>
        <th>Total Sold</th>
    </tr>

<?php
$sql = "SELECT products.name, SUM(sales.quantity) as total_sold
        FROM sales
        JOIN products ON sales.product_id = products.id
        GROUP BY products.id
        ORDER BY total_sold DESC
        LIMIT 10";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    echo "<tr>
            <td>{$row['name']}</td>
            <td>{$row['total_sold']}</td>
          </tr>";
}
?>
</table>
</body>
</html>