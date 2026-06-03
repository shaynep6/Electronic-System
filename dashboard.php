<?php
include 'db.php';
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

/* CART INIT */
if(!isset($_SESSION['cart'])){
    $_SESSION['cart'] = [];
}

$cart_count = 0;
foreach($_SESSION['cart'] as $item){
    $cart_count += $item['qty'];
}

/* FEEDBACK COUNT */
$uid = $_SESSION['user_id'];
$feedback_count = 0;

$res = $conn->query("
    SELECT COUNT(*) as total 
    FROM comments 
    WHERE user_id=$uid AND reply IS NOT NULL AND is_read=0
");

if($res){
    $feedback_count = $res->fetch_assoc()['total'] ?? 0;
}

/* ADD TO CART */
if(isset($_POST['add_to_cart'])){

    $id = (int)$_POST['product_id'];
    $qty = (int)$_POST['qty'];

    $stmt = $conn->prepare("SELECT * FROM products WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $product = $stmt->get_result()->fetch_assoc();

    if($product){

        if(isset($_SESSION['cart'][$id])){
            $_SESSION['cart'][$id]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$id] = [
                'id'=>$product['id'],
                'name'=>$product['name'],
                'price'=>$product['price'],
                'qty'=>$qty
            ];
        }

        echo "<script>alert('Added to cart!');window.location='dashboard.php';</script>";
        exit();
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>JSP SHOP</title>

<style>
body{
    font-family:Arial;
    background:linear-gradient(135deg,#0f172a,#020617);
    color:#fff;
}

.container{max-width:1200px;margin:auto;padding:20px;}

.header{
    display:flex;
    justify-content:space-between;
    align-items:center;
}

.logo{display:flex;gap:10px;align-items:center;}
.logo-icon{background:#38bdf8;padding:8px;border-radius:10px;}

.nav a{color:#38bdf8;margin-left:15px;text-decoration:none;font-weight:bold;}

.product-grid{
    display:flex;
    flex-wrap:wrap;
    gap:20px;
    justify-content:center;
}

.product-card{
    background:#1e293b;
    width:220px;
    padding:15px;
    border-radius:12px;
    text-align:center;
}

.product-img{
    width:160px;
    height:160px;
    object-fit:cover;
    border-radius:10px;
    cursor:pointer;
    transition:0.3s;
}

.product-img:hover{
    transform:scale(1.05);
}

button{
    width:100%;
    margin-top:5px;
    padding:6px;
    background:#38bdf8;
    border:none;
    cursor:pointer;
    border-radius:6px;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.8);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:#1e293b;
    width:500px;
    padding:20px;
    border-radius:12px;
    animation:zoom 0.3s;
    position:relative;
}

@keyframes zoom{
    from{transform:scale(0.5);}
    to{transform:scale(1);}
}

.close{
    position:absolute;
    right:10px;
    top:5px;
    font-size:25px;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<div class="header">
    <div class="logo">🛒 <b>JSP SHOP</b></div>

    <div class="nav">
        <a href="cart.php">Cart (<?= $cart_count ?>)</a>
        <a href="feedback.php">Feedback (<?= $feedback_count ?>)</a>
        <a href="logout.php">Logout</a>
    </div>
</div>

<h2>Welcome <?= $_SESSION['username'] ?></h2>

<div class="product-grid">

<?php
$products = $conn->query("SELECT * FROM products WHERE quantity>0");

while($p=$products->fetch_assoc()):
?>

<div class="product-card">

<!-- CLICK = OPEN MODAL -->
<img src="<?= $p['image'] ?>"
     class="product-img"
     onclick="openModal(<?= $p['id'] ?>)">

<h4><?= $p['name'] ?></h4>
<p>₱<?= $p['price'] ?></p>

<form method="POST">
<input type="hidden" name="product_id" value="<?= $p['id'] ?>">
<input type="number" name="qty" value="1" min="1" max="<?= $p['quantity'] ?>">
<button name="add_to_cart">Add to Cart</button>
</form>

</div>

<?php endwhile; ?>

</div>

</div>

<!-- MODAL -->
<div id="modal" class="modal">
<div class="modal-content">
<span class="close" onclick="closeModal()">&times;</span>
<div id="modalBody">Loading...</div>
</div>
</div>

<script>
function openModal(id){
    document.getElementById("modal").style.display="flex";

    fetch("product_view.php?id="+id)
    .then(res=>res.text())
    .then(data=>{
        document.getElementById("modalBody").innerHTML=data;
    });
}

function closeModal(){
    document.getElementById("modal").style.display="none";
}
</script>

</body>
</html>