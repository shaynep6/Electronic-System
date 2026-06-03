<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Fast Moving Products</title>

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

        .btn {
            padding: 10px 20px;
            background: #38bdf8;
            color: black;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: #1e293b;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #334155;
        }

        th {
            background: #38bdf8;
            color: black;
        }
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
$sql = "
    SELECT products.name, SUM(sales.quantity) as total_sold
    FROM sales
    JOIN products ON sales.product_id = products.id
    GROUP BY sales.product_id
    ORDER BY total_sold DESC
    LIMIT 10
";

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