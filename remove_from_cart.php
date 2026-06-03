<?php
session_start();

$id = $_GET['id'] ?? 0;

if(isset($_SESSION['cart'])){
    foreach($_SESSION['cart'] as $k => $item){
        if($item['id'] == $id){
            unset($_SESSION['cart'][$k]);
            break;
        }
    }
    // Reindex array
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

header("Location: pos1.php");
exit;