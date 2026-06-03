<?php
session_start();
include 'db.php';

// Initialize cart if not set
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Point of Sale (POS)</title>
    <link rel="stylesheet" href="style.css"> 
</head>
<body>

<div class="container">
    <!-- BACK TO HOME BUTTON -->
    <div style="margin-bottom:20px;">
        <a href="admin_dashboard.php">
            <button style="background:#0ea5e9;color:white;padding:10px 20px;border:none;border-radius:5px;cursor:pointer;box-shadow:0 2px 5px rgba(0,0,0,0.3);">
                ⬅ Back to Home
            </button>
        </a>
    </div>

    <!-- POS Header -->
    <h2 style="color:#38bdf8;text-align:center;margin-bottom:20px;">💰 Point of Sale (POS)</h2>

    <!-- Search Bar -->
    <div style="text-align:center;margin-bottom:30px;">
        <form method="GET" action="pos1.php" style="display:inline-block;width:80%;max-width:500px;">
            <input type="text" name="search" placeholder="Search product..." 
                   style="width:70%;padding:10px;border-radius:5px;border:none;box-shadow:0 2px 5px rgba(0,0,0,0.3);">
            <button type="submit" style="padding:10px 15px;border:none;border-radius:5px;background:#38bdf8;color:black;cursor:pointer;box-shadow:0 2px 5px rgba(0,0,0,0.3);">
                Search
            </button>
        </form>
    </div>

    <!-- Product Grid -->
    <?php
    $search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
    $sql = "SELECT * FROM products";

    if($search_query != ''){
        $stmt = $conn->prepare("SELECT * FROM products WHERE name LIKE ?");
        $like = "%".$search_query."%";
        $stmt->bind_param("s", $like);
        $stmt->execute();
        $products = $stmt->get_result();
    } else {
        $products = $conn->query($sql);
    }
    ?>

    <div class="product-grid" style="display:flex;flex-wrap:wrap;gap:20px;justify-content:center;">
    <?php while($p = $products->fetch_assoc()): ?>
        <div class="product-card" style="background:#1e293b;padding:15px;border-radius:10px;width:200px;text-align:center;box-shadow:0 2px 10px rgba(0,0,0,0.5);transition: transform 0.2s;">

            <!-- PRODUCT IMAGE -->
            <img src="<?= $p['image'] ?>" alt="<?= $p['name'] ?>" 
                 style="width:150px;height:150px;object-fit:cover;border-radius:10px;margin-bottom:10px;">

            <!-- PRODUCT INFO -->
            <h4 style="color:#38bdf8;margin:5px 0;"><?= $p['name'] ?></h4>
            <p style="color:#f1f5f9;margin:3px 0;">₱<?= number_format($p['price'],2) ?></p>
            <p style="color:#94a3b8;margin:3px 0;">Stock: <?= $p['quantity'] ?></p>

            <!-- ADD TO CART FORM -->
            <form method="POST" action="add_to_cart.php">
                <input type="hidden" name="product_id" value="<?= $p['id'] ?>">
                <input type="number" name="qty" min="1" max="<?= $p['quantity'] ?>" value="1" 
                       style="width:60px;margin-bottom:10px;"><br>
                <button type="submit" style="background:#38bdf8;color:black;padding:5px 10px;border:none;border-radius:5px;cursor:pointer;">
                    Add to Cart
                </button>
            </form>
        </div>
    <?php endwhile; ?>
    </div>

    <!-- Cart Section -->
    <div class="card" style="background:#1e293b;padding:20px;border-radius:10px;margin-top:40px;box-shadow:0 2px 10px rgba(0,0,0,0.5);max-width:900px;margin-left:auto;margin-right:auto;">
        <h3 style="color:#38bdf8;margin-bottom:15px;">🛒 Cart</h3>
        <?php if(count($_SESSION['cart']) > 0): ?>
            <table style="width:100%;border-collapse:collapse;">
                <tr style="background:#38bdf8;color:black;">
                    <th>Name</th>
                    <th>Price</th>
                    <th>Qty</th>
                    <th>Total</th>
                    <th>Action</th>
                </tr>
                <?php
                $grandTotal = 0;
                foreach($_SESSION['cart'] as $item):
                    $total = $item['price'] * $item['qty'];
                    $grandTotal += $total;
                ?>
                <tr style="border-bottom:1px solid #334155;text-align:center;">
                    <td><?= $item['name'] ?></td>
                    <td>₱<?= number_format($item['price'],2) ?></td>
                    <td><?= $item['qty'] ?></td>
                    <td>₱<?= number_format($total,2) ?></td>
                    <td><a href="remove_from_cart.php?id=<?= $item['id'] ?>" style="color:#f87171;">Remove</a></td>
                </tr>
                <?php endforeach; ?>
                <tr>
                    <td colspan="3" style="text-align:right;font-weight:bold;">Grand Total:</td>
                    <td colspan="2" style="font-weight:bold;">₱<?= number_format($grandTotal,2) ?></td>
                </tr>
            </table>
            <form action="checkout.php" method="POST" style="margin-top:15px;text-align:right;">
                <button type="submit" style="background:#0ea5e9;color:white;padding:8px 15px;border:none;border-radius:5px;cursor:pointer;">
                    Checkout
                </button>
            </form>
        <?php else: ?>
            <p style="color:#f87171;text-align:center;">Cart is empty.</p>
        <?php endif; ?>
    </div>

</div>

</body>
</html>