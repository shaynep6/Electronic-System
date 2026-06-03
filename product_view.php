<?php
session_start();
$conn = new mysqli("localhost", "root", "", "electronics_inventory");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ============================================================
// DEBUG MODE — set to true kung gusto mong makita ang errors
// I-set pabalik sa false pagkatapos mag-work
// ============================================================
$DEBUG = false;

if($DEBUG){
    ini_set('display_errors', 1);
    error_reporting(E_ALL);
    echo "<div style='background:#fef9c3;padding:12px;margin:10px;border-radius:8px;font-family:monospace;font-size:13px;'>";
    echo "<b>SESSION:</b> "; print_r($_SESSION); echo "<br>";
    echo "<b>POST:</b> ";    print_r($_POST);    echo "<br>";
    echo "<b>GET:</b> ";     print_r($_GET);     echo "<br>";
    echo "</div>";
}

/* =========================
   REVIEW SAVE
========================= */
if(isset($_POST['submit_review'])){

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $user_id    = (int)$_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $comment    = trim($_POST['comment']);

    if($comment !== ""){
        $stmt = $conn->prepare("INSERT INTO reviews (user_id, product_id, comment, created_at) VALUES (?, ?, ?, NOW())");
        if($stmt){
            $stmt->bind_param("iis", $user_id, $product_id, $comment);
            $stmt->execute();
            $stmt->close();
        } else {
            if($DEBUG) die("Prepare failed (reviews): " . $conn->error);
        }
    }

    header("Location: product_view.php?id=" . $product_id . "&review=1");
    exit();
}

/* =========================
   RATING SAVE/UPDATE
========================= */
if(isset($_POST['rate_product'])){

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $user_id    = (int)$_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $rating     = (int)$_POST['rating'];

    if($rating >= 1 && $rating <= 5){

        $check = $conn->prepare("SELECT id FROM ratings WHERE user_id = ? AND product_id = ?");
        if($check){
            $check->bind_param("ii", $user_id, $product_id);
            $check->execute();
            $res = $check->get_result();
            $check->close();

            if($res->num_rows > 0){
                $upd = $conn->prepare("UPDATE ratings SET rating = ? WHERE user_id = ? AND product_id = ?");
                if($upd){
                    $upd->bind_param("iii", $rating, $user_id, $product_id);
                    $upd->execute();
                    $upd->close();
                }
            } else {
                $ins = $conn->prepare("INSERT INTO ratings (user_id, product_id, rating) VALUES (?, ?, ?)");
                if($ins){
                    $ins->bind_param("iii", $user_id, $product_id, $rating);
                    $ins->execute();
                    $ins->close();
                }
            }
        } else {
            if($DEBUG) die("Prepare failed (ratings check): " . $conn->error);
        }
    }

    header("Location: product_view.php?id=" . $product_id . "&rated=1");
    exit();
}

/* =========================
   ADD TO CART
========================= */
if(isset($_POST['add_to_cart'])){

    if(!isset($_SESSION['user_id'])){
        header("Location: login.php");
        exit();
    }

    $user_id    = (int)$_SESSION['user_id'];
    $product_id = (int)$_POST['product_id'];
    $qty        = max(1, (int)$_POST['qty']);

    $check = $conn->prepare("SELECT id, quantity FROM cart WHERE user_id = ? AND product_id = ?");
    if($check){
        $check->bind_param("ii", $user_id, $product_id);
        $check->execute();
        $res = $check->get_result();
        $check->close();

        if($res->num_rows > 0){
            $row     = $res->fetch_assoc();
            $new_qty = $row['quantity'] + $qty;
            $upd     = $conn->prepare("UPDATE cart SET quantity = ? WHERE id = ?");
            if($upd){ $upd->bind_param("ii", $new_qty, $row['id']); $upd->execute(); $upd->close(); }
        } else {
            $ins = $conn->prepare("INSERT INTO cart (user_id, product_id, quantity) VALUES (?, ?, ?)");
            if($ins){ $ins->bind_param("iii", $user_id, $product_id, $qty); $ins->execute(); $ins->close(); }
        }
    }

    header("Location: product_view.php?id=" . $product_id . "&cart=1");
    exit();
}

/* =========================
   LOAD PRODUCT
========================= */
if(!isset($_GET['id'])){
    header("Location: dashboard.php");
    exit();
}

$id   = (int)$_GET['id'];
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$product = $stmt->get_result()->fetch_assoc();
$stmt->close();

if(!$product){
    echo "Product not found.";
    exit();
}

/* =========================
   RATING SUMMARY
========================= */
$stmt = $conn->prepare("SELECT ROUND(AVG(rating),1) AS avg_rating, COUNT(*) AS total FROM ratings WHERE product_id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$rating_data = $stmt->get_result()->fetch_assoc();
$stmt->close();

$avg_rating  = $rating_data['avg_rating'] ?? 0;
$total_votes = $rating_data['total']      ?? 0;

/* =========================
   USER'S OWN RATING
========================= */
$user_rating = 0;
if(isset($_SESSION['user_id'])){
    $uid  = (int)$_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT rating FROM ratings WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $uid, $id);
    $stmt->execute();
    $row = $stmt->get_result()->fetch_assoc();
    $stmt->close();
    if($row) $user_rating = $row['rating'];
}

/* =========================
   REVIEWS
========================= */
$stmt = $conn->prepare("
    SELECT r.comment, r.created_at, u.username
    FROM reviews r
    LEFT JOIN users u ON u.id = r.user_id
    WHERE r.product_id = ?
    ORDER BY r.id DESC
");
$stmt->bind_param("i", $id);
$stmt->execute();
$reviews_result = $stmt->get_result();
$stmt->close();

$reviews = [];
while($row = $reviews_result->fetch_assoc()){
    $reviews[] = $row;
}

/* =========================
   FLASH MESSAGES
========================= */
$msg_cart   = isset($_GET['cart'])   ? "✅ Added to cart!"   : "";
$msg_rated  = isset($_GET['rated'])  ? "⭐ Rating saved!"    : "";
$msg_review = isset($_GET['review']) ? "💬 Review posted!"   : "";
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($product['name']) ?></title>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
:root {
    --bg:     #f5f6f8;
    --card:   #ffffff;
    --text:   #111827;
    --muted:  #6b7280;
    --border: #e5e7eb;
    --yellow: #f59e0b;
    --green:  #22c55e;
    --blue:   #38bdf8;
    --radius: 14px;
    --shadow: 0 2px 14px rgba(0,0,0,0.07);
}
body { background:var(--bg); font-family:'DM Sans',sans-serif; color:var(--text); min-height:100vh; }
.container { max-width:1100px; margin:0 auto; padding:24px 16px; }
.back {
    display:inline-flex; align-items:center; gap:6px;
    margin-bottom:18px; padding:8px 14px;
    background:#111827; color:#fff;
    border-radius:8px; text-decoration:none;
    font-size:13px; font-weight:600; transition:opacity .2s;
}
.back:hover { opacity:.85; }
.flash { padding:10px 16px; border-radius:8px; margin-bottom:14px; font-weight:600; font-size:14px; display:inline-block; }
.flash-green  { background:#dcfce7; color:#15803d; }
.flash-yellow { background:#fef9c3; color:#92400e; }
.flash-blue   { background:#e0f2fe; color:#0369a1; }
.grid { display:grid; grid-template-columns:1.15fr 1fr; gap:18px; align-items:start; }
.card { background:var(--card); border-radius:var(--radius); padding:20px; box-shadow:var(--shadow); }
.product-img { width:100%; border-radius:10px; object-fit:cover; max-height:320px; }
.product-name { font-family:'DM Serif Display',serif; font-size:22px; margin:14px 0 4px; }
.price { font-size:22px; font-weight:700; margin:4px 0 8px; }
.stars-row { display:flex; align-items:center; gap:8px; margin-bottom:14px; }
.stars-row .avg { color:var(--yellow); font-weight:700; }
.stars-row .cnt { color:var(--muted); font-size:13px; }
hr { border:none; border-top:1px solid var(--border); margin:14px 0; }
label { display:block; font-size:13px; font-weight:600; color:var(--muted); margin:10px 0 4px; }
select, input[type="number"], textarea {
    width:100%; padding:10px 12px;
    border:1.5px solid var(--border); border-radius:8px;
    font-family:inherit; font-size:14px;
    color:var(--text); background:#fafafa;
    outline:none; transition:border-color .2s;
}
select:focus, input[type="number"]:focus, textarea:focus { border-color:#9ca3af; background:#fff; }
textarea { resize:vertical; min-height:90px; }
.btn {
    display:block; width:100%; padding:11px; border:none;
    border-radius:8px; font-family:inherit; font-size:14px;
    font-weight:700; cursor:pointer; margin-top:8px;
    transition:opacity .2s, transform .1s;
}
.btn:hover  { opacity:.9; transform:translateY(-1px); }
.btn:active { transform:translateY(0); }
.btn-yellow { background:#facc15; color:#111; }
.btn-blue   { background:var(--blue); color:#fff; }
.btn-green  { background:var(--green); color:#fff; }
.btn-dark   { background:#111827; color:#fff; }
.hint { font-size:12px; color:var(--muted); margin-top:4px; }
.section-title { font-family:'DM Serif Display',serif; font-size:18px; margin-bottom:14px; }
.review-card { background:#f9fafb; border:1px solid var(--border); border-radius:10px; padding:14px; margin-bottom:10px; }
.review-card .author { font-weight:700; font-size:14px; }
.review-card .body   { font-size:14px; color:#374151; margin:8px 0 6px; line-height:1.55; }
.review-card .date   { font-size:12px; color:#9ca3af; }
.no-reviews { color:var(--muted); font-size:14px; padding:14px; background:#f9fafb; border-radius:10px; border:1px dashed var(--border); text-align:center; }
.login-note { font-size:13px; color:var(--muted); }
.login-note a { color:#2563eb; }
@media(max-width:768px){ .grid { grid-template-columns:1fr; } .product-img { max-height:260px; } }
</style>
</head>
<body>
<div class="container">

    <a href="dashboard.php" class="back">← Back</a>

    <?php if($msg_cart):   echo "<div class='flash flash-blue'>$msg_cart</div>";    endif; ?>
    <?php if($msg_rated):  echo "<div class='flash flash-yellow'>$msg_rated</div>"; endif; ?>
    <?php if($msg_review): echo "<div class='flash flash-green'>$msg_review</div>"; endif; ?>

    <div class="grid">

        <!-- LEFT -->
        <div class="card">
            <img src="<?= htmlspecialchars($product['image']) ?>" alt="<?= htmlspecialchars($product['name']) ?>" class="product-img">
            <h1 class="product-name"><?= htmlspecialchars($product['name']) ?></h1>
            <div class="price">₱<?= number_format($product['price'], 2) ?></div>
            <div class="stars-row">
                <span class="avg">⭐ <?= $avg_rating ?: '0.0' ?>/5</span>
                <span class="cnt">(<?= $total_votes ?> vote<?= $total_votes != 1 ? 's' : '' ?>)</span>
            </div>
            <?php if(!empty($product['description'])): ?>
                <p style="font-size:14px;color:#374151;line-height:1.6;margin-bottom:10px;">
                    <?= nl2br(htmlspecialchars($product['description'])) ?>
                </p>
            <?php endif; ?>
            <hr>

            <!-- RATING -->
            <?php if(isset($_SESSION['user_id'])): ?>
            <form method="POST" action="product_view.php?id=<?= $id ?>">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <label>Your Rating</label>
                <select name="rating" required>
                    <option value="">— Select a rating —</option>
                    <option value="5" <?= $user_rating==5?'selected':'' ?>>★★★★★ Excellent (5)</option>
                    <option value="4" <?= $user_rating==4?'selected':'' ?>>★★★★☆ Good (4)</option>
                    <option value="3" <?= $user_rating==3?'selected':'' ?>>★★★☆☆ Average (3)</option>
                    <option value="2" <?= $user_rating==2?'selected':'' ?>>★★☆☆☆ Poor (2)</option>
                    <option value="1" <?= $user_rating==1?'selected':'' ?>>★☆☆☆☆ Terrible (1)</option>
                </select>
                <?php if($user_rating): ?>
                    <p class="hint">Your current rating: <?= $user_rating ?>/5 — submit to update.</p>
                <?php endif; ?>
                <button type="submit" name="rate_product" value="1" class="btn btn-yellow">⭐ Submit Rating</button>
            </form>
            <?php else: ?>
                <p class="login-note"><a href="login.php">Login</a> to rate this product.</p>
            <?php endif; ?>
            <hr>

            <!-- CART -->
            <form method="POST" action="product_view.php?id=<?= $id ?>">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <label>Quantity</label>
                <input type="number" name="qty" value="1" min="1">
                <button type="submit" name="add_to_cart" value="1" class="btn btn-blue">🛒 Add to Cart</button>
            </form>

            <!-- BUY NOW -->
            <form method="POST" action="checkout.php">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <input type="hidden" name="qty" value="1">
                <button type="submit" class="btn btn-green" style="margin-top:8px;">⚡ Buy Now</button>
            </form>
        </div>

        <!-- RIGHT -->
        <div class="card">
            <h2 class="section-title">💬 Write a Review</h2>

            <?php if(isset($_SESSION['user_id'])): ?>
            <form method="POST" action="product_view.php?id=<?= $id ?>">
                <input type="hidden" name="product_id" value="<?= $id ?>">
                <label>Your Review</label>
                <textarea name="comment" placeholder="Share your experience with this product..." required></textarea>
                <button type="submit" name="submit_review" value="1" class="btn btn-dark">Submit Review</button>
            </form>
            <?php else: ?>
                <p class="login-note"><a href="login.php">Login</a> to write a review.</p>
            <?php endif; ?>

            <hr>

            <h3 class="section-title" style="font-size:16px;margin-bottom:12px;">
                Customer Reviews
                <?php if(count($reviews) > 0): ?>
                    <span style="font-family:'DM Sans';font-size:13px;font-weight:600;color:var(--muted);">(<?= count($reviews) ?>)</span>
                <?php endif; ?>
            </h3>

            <?php if(count($reviews) > 0): ?>
                <?php foreach($reviews as $r): ?>
                    <div class="review-card">
                        <span class="author"><?= htmlspecialchars($r['username'] ?? 'Anonymous') ?></span>
                        <p class="body"><?= nl2br(htmlspecialchars($r['comment'])) ?></p>
                        <span class="date"><?= htmlspecialchars($r['created_at']) ?></span>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="no-reviews">No reviews yet. Be the first! 🙌</div>
            <?php endif; ?>
        </div>

    </div>
</div>
</body>
</html>
