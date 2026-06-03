<?php
include 'db.php';

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $category_id = $_POST['category'];
    $price = $_POST['price'];
    $quantity = $_POST['quantity'];

    // Handle image upload
    if(isset($_FILES['image']) && $_FILES['image']['error'] == 0){
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $targetDir = 'uploads/';
        
        // Create uploads folder if it doesn't exist
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);

        $filename = uniqid() . "." . $ext;
        $targetFile = $targetDir . $filename;

        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = $targetFile;

            // Insert into DB
            $stmt = $conn->prepare("INSERT INTO products (name, category_id, price, quantity, image) VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("sidis", $name, $category_id, $price, $quantity, $imagePath);

            if($stmt->execute()){
                // Success! Redirect to index.php
                header("Location: index.php?success=1");
                exit();
            } else {
                die("❌ Database error: " . $stmt->error);
            }
        } else {
            die("❌ Failed to upload image. Check folder permissions.");
        }
    } else {
        die("❌ No image selected or upload error. Error code: " . $_FILES['image']['error']);
    }
} else {
    die("❌ Invalid request method.");
}
?>