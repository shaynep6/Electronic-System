<?php
include 'db.php';

$name = $_POST['name'] ?? '';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
    <meta http-equiv="refresh" content="5;url=index.php"> <!-- auto balik home after 5s -->
    <style>
        body {
            background: #0f172a;
            color: white;
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .box {
            background: #1e293b;
            padding: 40px;
            border-radius: 12px;
            text-align: center;
            box-shadow: 0 0 20px black;
            width: 400px;
        }

        h1 {
            color: #38bdf8;
        }

        .success {
            color: #4ade80;
            font-size: 20px;
            margin: 10px 0;
        }

        .error {
            color: #f87171;
            font-size: 20px;
            margin: 10px 0;
        }

        a button {
            margin-top: 20px;
            padding: 12px 18px;
            background: #38bdf8;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        a button:hover {
            background: #0ea5e9;
        }
    </style>
</head>
<body>

<div class="box">

<?php
if ($name == '') {
    echo "<p class='error'>❌ No product specified</p>";
} else {
    $result = $conn->query("DELETE FROM products WHERE name='$name'");

    if ($conn->affected_rows > 0) {
        echo "<h1>✅ Product Deleted Successfully</h1>";
        echo "<p class='success'>Product: $name</p>";
        echo "<p>Redirecting to Home in 5 seconds...</p>";
    } else {
        echo "<h1 class='error'>❌ Product not found</h1>";
        echo "<p>Redirecting to Home in 5 seconds...</p>";
    }
}
?>

<br>
<a href="index.php">
    <button>⬅ Back to Home</button>
</a>

</div>

</body>
</html>