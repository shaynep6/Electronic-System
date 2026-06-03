<?php
include 'db.php'; 
session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: login.php"); 
    exit;
}

$uid = $_SESSION['user_id'];

// ================= SEND MESSAGE =================
if(isset($_POST['send'])){
    $title = $_POST['title'];
    $msg = $_POST['message'];

    $fullMsg = "Subject: $title\n$msg";

    $stmt = $conn->prepare("INSERT INTO comments(user_id,message) VALUES(?,?)");
    $stmt->bind_param("is", $uid, $fullMsg);
    $stmt->execute();

    header("Location: feedback.php");
    exit;
}

// ================= FETCH WITH REPLIES =================
$stmt = $conn->prepare("
    SELECT c.*, r.reply
    FROM comments c
    LEFT JOIN replies r ON r.comment_id = c.id
    WHERE c.user_id=?
    ORDER BY c.created_at DESC
");
$stmt->bind_param("i", $uid);
$stmt->execute();
$result = $stmt->get_result();

$messages = [];

while($row = $result->fetch_assoc()){
    $messages[] = $row;
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Feedback</title>

<style>
body{font-family:Arial;background:#0f172a;color:#fff;padding:20px;}
.container{max-width:800px;margin:auto;}
input,textarea{width:100%;padding:10px;margin:10px 0;border-radius:6px;border:none;}
button{padding:10px;background:#38bdf8;border:none;border-radius:6px;font-weight:bold;}
.msg{background:#1e293b;padding:12px;border-radius:10px;margin-bottom:15px;}
.reply{margin-top:10px;padding:10px;background:#020617;border-left:5px solid #4ade80;}
</style>

</head>
<body>

<div class="container">

<h1>💬 Feedback</h1>

<form method="POST">
<input type="text" name="title" placeholder="Subject" required>
<textarea name="message" placeholder="Message..." required></textarea>
<button name="send">Send</button>
</form>

<h2>Messages</h2>

<?php foreach($messages as $m): ?>

<div class="msg">

<strong>You:</strong><br>
<?= nl2br($m['message']) ?>

<?php if(!empty($m['reply'])): ?>
<div class="reply">
<strong>Admin:</strong><br>
<?= nl2br($m['reply']) ?>
</div>
<?php endif; ?>

</div>

<?php endforeach; ?>

<?php if(empty($messages)): ?>
<p>No messages yet.</p>
<?php endif; ?>

</div>

</body>
</html>