<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Electronics Inventory System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h1>⚡ Electronics Inventory</h1>

    <!-- GO TO POS -->
    <a href="pos1.php" class="btn pos-btn">Go to POS</a>

    <!-- GRID CARDS -->
    <div class="grid">

        <!-- ADD PRODUCT -->
        <div class="card">
            <h2>Add Product</h2>
            <form action="add_product.php" method="POST" enctype="multipart/form-data">
                <input type="text" name="name" placeholder="Product Name" required>
                <select name="category">
                    <?php
                        $cat = $conn->query("SELECT * FROM categories");
                        while($c = $cat->fetch_assoc()){
                            echo "<option value='{$c['id']}'>{$c['name']}</option>";
                        }
                    ?>
                </select>
                <input type="number" step="0.01" name="price" placeholder="Price" required>
                <input type="number" name="quantity" placeholder="Quantity" required>
                <input type="file" name="image" required>
                <button type="submit" class="btn">Add</button>
            </form>
        </div>

        <!-- SEARCH PRODUCT -->
        <div class="card">
            <h2>Search Product</h2>
            <form action="search_product.php" method="GET">
                <input type="text" name="search" placeholder="Search..." required>
                <button class="btn">Search</button>
            </form>
        </div>

        <!-- UPDATE QUANTITY -->
        <div class="card">
            <h2>Update Quantity</h2>
            <form action="update_quantity.php" method="POST">
                <input type="text" name="name" placeholder="Product Name">
                <input type="number" name="quantity" placeholder="+ / -">
                <button class="btn">Update</button>
            </form>
        </div>

        <!-- DELETE PRODUCT -->
        <div class="card">
            <h2>Delete Product</h2>
            <form action="delete_product.php" method="POST" onsubmit="return confirm('Are you sure you want to delete this product?');">
                <input type="text" name="name" placeholder="Product Name" required>
                <button type="submit" class="btn delete-btn">Delete</button>
            </form>
        </div>

    </div>

    <!-- PRODUCT LIST TABLE -->
    <div class="card">
        <h2>Product List</h2>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Stock</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT products.*, categories.name AS category_name
                                FROM products
                                JOIN categories ON products.category_id = categories.id";
                        $result = $conn->query($sql);
                        while($row = $result->fetch_assoc()){
                            echo "<tr>
                                <td>{$row['name']}</td>
                                <td>{$row['category_name']}</td>
                                <td>{$row['price']}</td>
                                <td>{$row['quantity']}</td>
                            </tr>";
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>

</div>

</body>
</html>