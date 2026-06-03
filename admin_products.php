<?php
include 'db.php';
session_start();

if(!isset($_SESSION['admin_id'])){
    header("Location: admin_login.php");
    exit;
}

// CREATE uploads folder if not exists
if(!is_dir("uploads")){
    mkdir("uploads");
}

// ================= ADD PRODUCT =================
if(isset($_POST['add'])){
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    $imgName = $_FILES['image']['name'];
    $imgTmp = $_FILES['image']['tmp_name'];

    if($imgName){
        $imgPath = "uploads/" . time() . "_" . $imgName;
        move_uploaded_file($imgTmp, $imgPath);
    } else {
        $imgPath = "";
    }

    $stmt = $conn->prepare("INSERT INTO products(name, category_id, price, quantity, image) VALUES(?,?,?,?,?)");
    $stmt->bind_param("sidds", $name, $cat, $price, $qty, $imgPath);
    $stmt->execute();

    header("Location: admin_products.php");
    exit;
}

// ================= DELETE =================
if(isset($_GET['delete'])){
    $id = (int)$_GET['delete'];

    $res = $conn->query("SELECT image FROM products WHERE id=$id");
    $row = $res->fetch_assoc();

    if(!empty($row['image']) && file_exists($row['image'])){
        unlink($row['image']);
    }

    $conn->query("DELETE FROM products WHERE id=$id");

    header("Location: admin_products.php");
    exit;
}

// ================= EDIT =================
if(isset($_POST['edit'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $cat = $_POST['category'];
    $price = $_POST['price'];
    $qty = $_POST['quantity'];

    if($_FILES['image']['name']){
        $imgName = $_FILES['image']['name'];
        $imgTmp = $_FILES['image']['tmp_name'];
        $imgPath = "uploads/" . time() . "_" . $imgName;

        move_uploaded_file($imgTmp, $imgPath);

        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, quantity=?, image=? WHERE id=?");
        $stmt->bind_param("siddsi", $name, $cat, $price, $qty, $imgPath, $id);
    } else {
        $stmt = $conn->prepare("UPDATE products SET name=?, category_id=?, price=?, quantity=? WHERE id=?");
        $stmt->bind_param("siddi", $name, $cat, $price, $qty, $id);
    }

    $stmt->execute();

    header("Location: admin_products.php");
    exit;
}

// ================= FETCH =================
$products = $conn->query("SELECT products.*, categories.name AS cat_name
FROM products 
JOIN categories ON products.category_id = categories.id");

$categories = $conn->query("SELECT * FROM categories");

// EDIT MODE
$edit_product = null;
if(isset($_GET['edit_id'])){
    $id = (int)$_GET['edit_id'];
    $res = $conn->query("SELECT * FROM products WHERE id=$id");
    $edit_product = $res->fetch_assoc();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Products</title>

<style>
body{
    font-family:Arial;
    background:#0f172a;
    color:#fff;
    padding:20px;
    text-align:center;
}

input,select,button{
    padding:10px;
    margin:5px;
    border-radius:6px;
    border:none;
}

button{
    background:#38bdf8;
    color:black;
    font-weight:bold;
    cursor:pointer;
}

table{
    width:90%;
    margin:auto;
    border-collapse:collapse;
    margin-top:20px;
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

img{
    width:70px;
    height:70px;
    object-fit:cover;
    border-radius:6px;
}

a.btn{
    padding:5px 10px;
    border-radius:6px;
    text-decoration:none;
    color:white;
}

a.delete{background:#f87171;}
a.edit{background:#34d399;color:black;}
</style>

</head>
<body>

<h1>📦 Manage Products</h1>
<a href="admin_dashboard.php">⬅ Back</a>

<h2><?= $edit_product ? "Edit Product" : "Add Product" ?></h2>

<form method="POST" enctype="multipart/form-data">

<?php if($edit_product): ?>
<input type="hidden" name="id" value="<?= $edit_product['id'] ?>">
<?php endif; ?>

<input type="text" name="name" placeholder="Product Name" required value="<?= $edit_product['name'] ?? '' ?>">

<select name="category" required>
<?php while($c=$categories->fetch_assoc()):
$selected = ($edit_product && $edit_product['category_id']==$c['id']) ? "selected" : "";
?>
<option value="<?= $c['id'] ?>" <?= $selected ?>><?= $c['name'] ?></option>
<?php endwhile; ?>
</select>

<input type="number" step="0.01" name="price" placeholder="Price" required value="<?= $edit_product['price'] ?? '' ?>">
<input type="number" name="quantity" placeholder="Stock" required value="<?= $edit_product['quantity'] ?? '' ?>">
<input type="file" name="image">

<button name="<?= $edit_product ? 'edit' : 'add' ?>">
<?= $edit_product ? 'Update' : 'Add Product' ?>
</button>

</form>

<h2>📋 Product List</h2>

<table>
<tr>
<th>Image</th>
<th>Name</th>
<th>Category</th>
<th>Price</th>
<th>Stock</th>
<th>Actions</th>
</tr>

<?php while($p=$products->fetch_assoc()): ?>
<tr>
<td>
<?php if($p['image']): ?>
<img src="<?= $p['image'] ?>">
<?php endif; ?>
</td>
<td><?= $p['name'] ?></td>
<td><?= $p['cat_name'] ?></td>
<td>₱<?= number_format($p['price'],2) ?></td>
<td><?= $p['quantity'] ?></td>
<td>
<a class="btn edit" href="admin_products.php?edit_id=<?= $p['id'] ?>">Edit</a>
<a class="btn delete" href="admin_products.php?delete=<?= $p['id'] ?>" onclick="return confirm('Delete product?')">Delete</a>
</td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>