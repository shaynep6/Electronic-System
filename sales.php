<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Sales / POS</title>

    <style>
        body {
            font-family: Arial;
            background: #0f172a;
            color: #fff;
            padding: 30px;
            text-align: center;
        }

        h1 { color: #38bdf8; }

        .btn {
            padding: 10px 20px;
            background: #38bdf8;
            color: black;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
        }

        form {
            margin: 20px auto;
        }

        select, input {
            padding: 10px;
            margin: 10px;
            border-radius: 8px;
            border: none;
        }
    </style>
</head>
<body>

<a href="index.php" class="btn">⬅ Home</a>

<h1>🛒 Sales / POS</h1>

<form method="POST">
    <select name="product_id">
        <?php
        $products = $conn->query("SELECT * FROM products");
        while($p = $products->fetch_assoc()){
            echo "<option value='{$p['id']}'>{$p['name']} - ₱{$p['price']}</option>";
        }
        ?>
    </select>

    <input type="number" name="qty" placeholder="Quantity" required>

    <button class="btn" name="sell">Sell</button>
</form>

<?php
if(isset($_POST['sell'])){
    $product_id = $_POST['product_id'];
    $qty = $_POST['qty'];

    // GET PRICE
    $p = $conn->query("SELECT * FROM products WHERE id=$product_id")->fetch_assoc();
    $price = $p['price'];

    $total = $price * $qty;

    // INSERT SALES
    $conn->query("INSERT INTO sales (product_id, quantity, total)
                  VALUES ('$product_id','$qty','$total')");

    // UPDATE STOCK
    $conn->query("UPDATE products 
                  SET quantity = quantity - $qty 
                  WHERE id=$product_id");

    echo "<p>✅ Sale recorded!</p>";
}
?>

</body>
</html>