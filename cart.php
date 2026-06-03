<?php
include 'db.php'; 
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); 
    exit;
}

// ================= CHECKOUT PROCESS =================
if(isset($_POST['checkout']) && isset($_SESSION['cart'])){

    foreach($_SESSION['cart'] as $pid=>$qty){

        $pid = (int)$pid;
        $qty = (int)$qty;

        $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
        $stmt->bind_param("i", $pid);
        $stmt->execute();
        $p = $stmt->get_result()->fetch_assoc();

        if($p){

            $price = (float)$p['price'];
            $total = $price * $qty;

            $user_id = (int)$_SESSION['user_id'];

            // ✅ SIMPLE INSERT (WALANG ERROR)
            $stmt2 = $conn->prepare("
                INSERT INTO sales(user_id, product_id, quantity, total) 
                VALUES(?,?,?,?)
            ");

            if(!$stmt2){
                die("ERROR PREPARE: " . $conn->error);
            }

            $stmt2->bind_param("iiid", $user_id, $pid, $qty, $total);

            if(!$stmt2->execute()){
                die("ERROR EXECUTE: " . $stmt2->error);
            }

            // UPDATE STOCK
            $stmt3 = $conn->prepare("UPDATE products SET quantity=quantity-? WHERE id=?");
            $stmt3->bind_param("ii", $qty, $pid);
            $stmt3->execute();
        }
    }

    // ✅ CLEAR CART PARA DI NA MAHALO
unset($_SESSION['cart']);

// ✅ REDIRECT TO RECEIPT (ETO ANG FIX)
header("Location: receipt.php");
exit;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Cart</title>
<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:#fff;
    text-align:center;
    padding:20px;
}
table{
    width:80%;
    margin:auto;
    border-collapse:collapse;
}
th,td{
    padding:10px;
    border:1px solid #334155;
    text-align:center;
}
th{
    background:#38bdf8;
    color:black;
}
button{
    padding:10px 20px;
    background:#38bdf8;
    color:black;
    border:none;
    border-radius:6px;
    cursor:pointer;
}
button:hover{
    background:#0ea5e9;
}
.success{
    color:#4ade80;
    font-weight:bold;
}
</style>
</head>

<body>

<h1>🛒 Your Cart</h1>
<a href="dashboard.php">⬅ Back to Dashboard</a>

<?php
// ✅ SUCCESS MESSAGE
if(isset($_GET['success'])){
    echo "<p class='success'>✅ Checkout complete! Thank you for your purchase.</p>";
}

// EMPTY CART
if(!isset($_SESSION['cart']) || empty($_SESSION['cart'])){
    echo "<p>Cart is empty!</p>"; 
    exit;
}

$cart = $_SESSION['cart'];
$total_price = 0;
?>

<form method="POST">

<table>
<tr>
    <th>Product</th>
    <th>Qty</th>
    <th>Price</th>
    <th>Subtotal</th>
</tr>

<?php
foreach($cart as $pid=>$qty){

    $pid = (int)$pid;
    $qty = (int)$qty;

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $pid);
    $stmt->execute();
    $p = $stmt->get_result()->fetch_assoc();

    if($p){

        $price = (float)$p['price'];
        $subtotal = $price * $qty;
        $total_price += $subtotal;
?>
<tr>
    <td><?php echo htmlspecialchars($p['name']); ?></td>
    <td><?php echo $qty; ?></td>
    <td>₱<?php echo number_format($price,2); ?></td>
    <td>₱<?php echo number_format($subtotal,2); ?></td>
</tr>
<?php
    }
}
?>

<tr>
    <td colspan="3"><strong>Total</strong></td>
    <td><strong>₱<?php echo number_format($total_price,2); ?></strong></td>
</tr>

</table>

<br>
<button type="submit" name="checkout">Checkout</button>

</form>

</body>
</html>