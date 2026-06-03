<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Tickets / Comments</title>
    <style>
        body { font-family: Arial; background:#0f172a; color:#fff; text-align:center; padding:30px;}
        h1 { color:#38bdf8;}
        input,textarea {padding:10px;margin:10px;border-radius:8px;border:none;width:80%;}
        .btn {padding:10px 20px;background:#38bdf8;color:black;border-radius:8px;text-decoration:none;font-weight:bold;}
        table {width:80%; margin:20px auto; border-collapse: collapse; background:#1e293b;}
        th, td { padding:12px; border-bottom:1px solid #334155; color:#fff;}
        th { background:#38bdf8; color:black;}
    </style>
</head>
<body>

<a href="index.php" class="btn">⬅ Home</a>
<h1>💬 Tickets / Comments</h1>

<form method="POST">
    <input type="text" name="username" placeholder="Your Name" required>
    <textarea name="comment" placeholder="Your Comment / Ticket" required></textarea><br>
    <button class="btn" name="submit">Submit</button>
</form>

<table>
    <tr>
        <th>Name</th>
        <th>Comment</th>
        <th>Date</th>
    </tr>

<?php
if(isset($_POST['submit'])){
    $user = $_POST['username'];
    $comment = $_POST['comment'];
    $conn->query("INSERT INTO tickets (username, comment) VALUES ('$user','$comment')");
}

// Display all comments
$all = $conn->query("SELECT * FROM tickets ORDER BY created_at DESC");
while($row = $all->fetch_assoc()){
    echo "<tr>
            <td>{$row['username']}</td>
            <td>{$row['comment']}</td>
            <td>{$row['created_at']}</td>
          </tr>";
}
?>
</table>
</body>
</html>