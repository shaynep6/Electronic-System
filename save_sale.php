<?php
include 'db.php';

$name = $_POST['name'];
$qty = $_POST['quantity'];
$total = $_POST['total'];

$conn->query("INSERT INTO sales (product_name, quantity, total)
              VALUES ('$name', '$qty', '$total')");
			  

?>