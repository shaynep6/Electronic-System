<?php
include 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$user_id = (int)$_SESSION['user_id'];

// ✅ KUHA LATEST CHECKOUT TIME
$latest = $conn->query("
    SELECT MAX(created_at) as latest_time 
    FROM sales 
    WHERE user_id = $user_id
")->fetch_assoc();

$latest_time = $latest['latest_time'] ?? null;

// ❗ kung walang data
if(!$latest_time){
    echo "No receipt found.";
    exit;
}

// ✅ KUHA LANG ITEMS NG HULING CHECKOUT
$stmt = $conn->prepare("
    SELECT s.*, p.name 
    FROM sales s
    JOIN products p ON s.product_id = p.id
    WHERE s.user_id=? AND s.created_at=?
");
$stmt->bind_param("is", $user_id, $latest_time);
$stmt->execute();
$result = $stmt->get_result();

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
<title>Receipt</title>

<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:#fff;
    text-align:center;
    padding:20px;
}
.receipt{
    background:#1e293b;
    padding:20px;
    border-radius:10px;
    width:400px;
    margin:auto;
}
table{
    width:100%;
    border-collapse:collapse;
}
td{
    padding:8px;
    border-bottom:1px solid #334155;
}
.total{
    font-weight:bold;
    font-size:18px;
}
button{
    margin-top:15px;
    padding:10px;
    border:none;
    border-radius:6px;
    background:#38bdf8;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="receipt">

<h2>🧾 JSP SHOP</h2>
<p>Thank you for your purchase!</p>
<p><small><?php echo $latest_time; ?></small></p>

<table>
<?php while($row = $result->fetch_assoc()){ 
    $subtotal = $row['total'];
    $total += $subtotal;
?>
<tr>
    <td><?php echo htmlspecialchars($row['name']); ?> x<?php echo $row['quantity']; ?></td>
    <td>₱<?php echo number_format($subtotal,2); ?></td>
</tr>
<?php } ?>
</table>

<p class="total">Total: ₱<?php echo number_format($total,2); ?></p>

<button onclick="window.print()">🖨️ Print</button>

<br><br>
<a href="dashboard.php" style="color:#38bdf8;">⬅ Back to Shop</a>

</div>

</body>
</html>