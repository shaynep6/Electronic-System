<?php
session_start();
include 'db.php';

$product_id = $_POST['product_id'] ?? 0;
$qty = intval($_POST['qty'] ?? 1);

// Get product info
$stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();

if($product){
    // Initialize cart
    if(!isset($_SESSION['cart'])) $_SESSION['cart'] = [];

    // Check if product already in cart
    $found = false;
    foreach($_SESSION['cart'] as &$item){
        if($item['id'] == $product_id){
            $item['qty'] += $qty;
            $found = true;
            break;
        }
    }
    if(!$found){
        $_SESSION['cart'][] = [
            'id' => $product['id'],
            'name' => $product['name'],
            'price' => $product['price'],
            'qty' => $qty
        ];
    }
}

header("Location: pos1.php"); // back to POS page
exit;