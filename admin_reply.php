<?php
include 'db.php';
session_start();

// OPTIONAL: check kung admin (kung may role system ka)
// if($_SESSION['role'] != 'admin'){ exit("Access denied"); }

// ================= HANDLE REPLY =================
if(isset($_POST['reply'])){
    $id = $_POST['id'];
    $reply = $_POST['reply_msg'];

    $stmt = $conn->prepare("UPDATE comments SET reply=?, is_read=0 WHERE id=?");
    $stmt->bind_param("si", $reply, $id);

    if($stmt->execute()){
        header("Location: admin_reply.php");
        exit;
    } else {
        echo "ERROR: " . $stmt->error;
    }
}

// ================= FETCH MESSAGES =================
$result = $conn->query("SELECT * FROM comments ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<title>Admin Panel - Replies</title>

<style>
body{
    font-family: Arial;
    background:#0f172a;
    color:#fff;
    padding:20px;
}

.container{
    max-width:900px;
    margin:auto;
}

.msg-box{
    background:#1e293b;
    padding:15px;
    border-radius:10px;
    margin-bottom:20px;
}

.user-msg{
    border-left:5px solid #38bdf8;
    padding-left:10px;
}

.reply-box{
    margin-top:10px;
    padding:10px;
    background:#020617;
    border-left:5px solid #4ade80;
    border-radius:6px;
}

textarea{
    width:100%;
    padding:10px;
    margin-top:10px;
    border-radius:6px;
    border:none;
}

button{
    margin-top:10px;
    padding:10px;
    background:#38bdf8;
    border:none;
    border-radius:6px;
    font-weight:bold;
    cursor:pointer;
}
</style>

</head>

<body>

<div class="container">

<h1>🛠 Admin Reply Panel</h1>

<?php while($row = $result->fetch_assoc()): ?>

<div class="msg-box">

    <!-- USER MESSAGE -->
    <div class="user-msg">
        <strong>User #<?= $row['user_id'] ?>:</strong><br>
        <?= nl2br($row['message']) ?>
    </div>

    <!-- EXISTING REPLY -->
    <?php if(!empty($row['reply'])): ?>
    <div class="reply-box">
        <strong>Your Reply:</strong><br>
        <?= nl2br($row['reply']) ?>
    </div>
    <?php endif; ?>

    <!-- REPLY FORM -->
    <form method="POST">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <textarea name="reply_msg" placeholder="Type your reply..." required></textarea>
        <button type="submit" name="reply">Send Reply</button>
    </form>

</div>

<?php endwhile; ?>

<?php if($result->num_rows == 0): ?>
<p>No messages found.</p>
<?php endif; ?>

</div>

</body>
</html>