<?php
session_start();
include 'db.php';

if(!isset($_SESSION['cart']) || count($_SESSION['cart']) == 0){
    header("Location: index.php");
    exit;
}

// Calculate total
$total = 0;
foreach($_SESSION['cart'] as $item){
    $total += $item['price'] * $item['qty'];
}

// Update stock
foreach($_SESSION['cart'] as $item){
    $stmt = $conn->prepare("UPDATE products SET quantity = quantity - ? WHERE id=?");
    $stmt->bind_param("ii", $item['qty'], $item['id']);
    $stmt->execute();
}

// Store cart temporarily for printing before clearing
$cartItems = $_SESSION['cart'];

// Clear cart after checkout
unset($_SESSION['cart']);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Receipt</title>
    <style>
        body{font-family:Arial;background:#0f172a;color:white;padding:20px;}
        .receipt{background:#1e293b;padding:20px;border-radius:10px;width:400px;margin:auto;}
        h2{color:#38bdf8;text-align:center;}
        table{width:100%;border-collapse:collapse;margin-top:10px;}
        th,td{padding:8px;text-align:center;border-bottom:1px solid #334155;}
        th{background:#38bdf8;color:black;}
        .total{font-weight:bold;}
        button{margin-top:15px;padding:8px 12px;border:none;border-radius:5px;background:#0ea5e9;color:white;cursor:pointer;}
    </style>
    <script>
        // Automatically open print dialog on page load
        window.onload = function() {
            window.print();
        }
    </script>
</head>
<body>

<div class="receipt">
    <h2>🧾 Receipt</h2>
    <table>
        <tr>
            <th>Name</th>
            <th>Price</th>
            <th>Qty</th>
            <th>Total</th>
        </tr>
        <?php foreach($cartItems as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>₱<?= number_format($item['price'],2) ?></td>
            <td><?= $item['qty'] ?></td>
            <td>₱<?= number_format($item['price']*$item['qty'],2) ?></td>
        </tr>
        <?php endforeach; ?>
        <tr>
            <td colspan="3" class="total">Grand Total</td>
            <td class="total">₱<?= number_format($total,2) ?></td>
        </tr>
    </table>

    <form action="pos1.php" method="POST">
        <button type="submit">Finish</button>
    </form>
</div>

</body>
</html>