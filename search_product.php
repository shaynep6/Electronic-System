<?php
include 'db.php';

// Kunin ang search keyword at tanggalin ang extra spaces
$keyword = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($keyword != '') {
    // Prepared statement para safe at case-insensitive exact match
    $stmt = $conn->prepare("
        SELECT products.*, categories.name AS category_name
        FROM products
        JOIN categories ON products.category_id = categories.id
        WHERE TRIM(LOWER(products.name)) = LOWER(?)
    ");
    $stmt->bind_param("s", $keyword);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $result = false;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Search Results</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional, para dark theme -->
</head>
<body>
<h1>Search Results</h1>

<div class="box">
<?php
if ($result && $result->num_rows > 0) {
    echo "<div class='table-container'><table>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Stock</th>
            </tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>
                <td>{$row['name']}</td>
                <td>{$row['category_name']}</td>
                <td>{$row['price']}</td>
                <td>{$row['quantity']}</td>
              </tr>";
    }
    echo "</table></div>";
} else {
    echo "<p>No products found</p>";
}
?>
<br>
<a href="index.php"><button>⬅ Back to Home</button></a>
</div>

</body>
</html>