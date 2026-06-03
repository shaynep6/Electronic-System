<?php
include 'db.php'; // database connection
session_start();

// Default admin info
$admin_username = "admin";
$admin_email = "admin@gmail.com";
$admin_password = "admin123";
$hashed_password = password_hash($admin_password, PASSWORD_DEFAULT);

// 1️⃣ Check if 'role' column exists, kung wala, idagdag
$check = $conn->query("SHOW COLUMNS FROM users LIKE 'role'");
if($check->num_rows == 0){
    $conn->query("ALTER TABLE users ADD COLUMN role ENUM('user','admin') DEFAULT 'user'");
}

// 2️⃣ Check if admin already exists
$res = $conn->query("SELECT * FROM users WHERE role='admin'");
if($res->num_rows == 0){
    $conn->query("INSERT INTO users (username,email,password,role) VALUES
    ('$admin_username','$admin_email','$hashed_password','admin')");
    echo "✅ Admin account created!<br>";
    echo "Username: $admin_username<br>Password: $admin_password";
} else {
    echo "ℹ️ Admin already exists!";
}
?>