<?php
include 'db.php';

$name = $_POST['name'];
$qty = $_POST['quantity'];

$result = $conn->query("SELECT price, quantity FROM products WHERE name='$name'");
$row = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Processing Sale</title>

    <!-- AUTO REDIRECT AFTER 3 SECONDS -->
    <meta http-equiv="refresh" content="3;url=index.php">

    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: #1e293b;
            padding: 30px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 0 15px black;
        }

        h1 {
            color: #38bdf8;
        }

        .success {
            color: #4ade80;
            font-size: 20px;
        }

        .error {
            color: #f87171;
            font-size: 20px;
        }

        .total {
            margin-top: 10px;
            font-size: 22px;
            color: #facc15;
        }

        a button {
            margin-top: 15px;
            padding: 10px 15px;
            background: #38bdf8;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a button:hover {
            background: #0ea5e9;
        }
    </style>
</head>
<body>

<div class="box">

<?php
if (!$row) {
    echo "<p class='error'>❌ Product not found</p>";
}
else if ($qty > $row['quantity']) {
    echo "<p class='error'>❌ Not enough stock!</p>";
}
else {
    $total = $row['price'] * $qty;

    // Update stock
    $newQty = $row['quantity'] - $qty;
    $conn->query("UPDATE products SET quantity='$newQty' WHERE name='$name'");

    // Save sale
    $conn->query("INSERT INTO sales (product_name, quantity, total)
                  VALUES ('$name', '$qty', '$total')");

    echo "<h1>✅ Sale Successful</h1>";
    echo "<p class='total'>Total: ₱" . number_format($total, 2) . "</p>";
    echo "<p>Redirecting to homepage...</p>";
}
?>

<br>
<a href="index.php">
    <button>⬅ Back to Home</button>
</a>

</div>

</body>
</html>