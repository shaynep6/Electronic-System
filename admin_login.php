<?php
include 'db.php';
session_start();

// Redirect if already logged in
if(isset($_SESSION['admin_id'])){
    header("Location: admin_dashboard.php");
    exit;
}

$error = '';

if(isset($_POST['login'])){
    $username = $_POST['username'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE username=? AND role='admin'");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $res = $stmt->get_result();

    if($res->num_rows > 0){
        $admin = $res->fetch_assoc();

        if(password_verify($password, $admin['password'])){
            $_SESSION['admin_id'] = $admin['id'];
            $_SESSION['admin_name'] = $admin['username'];
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>JSP SHOP - Admin Login</title>

<style>
body { 
    font-family: Arial; 
    background: linear-gradient(135deg,#0f172a,#020617); 
    color:#fff; 
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
    margin:0;
}

/* SAME CONTAINER AS USER */
.container{
    background:#1e293b;
    padding:30px;
    border-radius:15px;
    width:350px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    text-align:center;
}

/* SAME LOGO */
.logo{
    display:flex;
    align-items:center;
    justify-content:center;
    gap:10px;
    margin-bottom:15px;
}
.logo-icon{
    font-size:28px;
    background:#38bdf8;
    padding:10px;
    border-radius:12px;
}
.logo-text{
    font-size:26px;
    font-weight:bold;
    letter-spacing:2px;
    background:linear-gradient(90deg,#38bdf8,#4ade80);
    -webkit-background-clip:text;
    -webkit-text-fill-color:transparent;
}

/* INPUT (SAME SA USER) */
form{
    width:100%;
}

input{
    width:100%;
    padding:12px;
    margin:10px 0;
    border-radius:8px;
    border:none;
    outline:none;
    box-sizing:border-box;
}

/* PASSWORD STYLE SAME */
.password-box{
    position:relative;
}

.password-box input{
    padding-right:40px;
}

.toggle-pass{
    position:absolute;
    right:10px;
    top:50%;
    transform:translateY(-50%);
    cursor:pointer;
    color:#000;
    font-size:14px;
}

/* BUTTON */
button{
    width:100%;
    padding:12px;
    background:#38bdf8;
    border:none;
    border-radius:8px;
    font-weight:bold;
    cursor:pointer;
}
button:hover{
    background:#0ea5e9;
}

/* ERROR */
.error{
    color:#f87171;
}
</style>

</head>

<body>

<div class="container">

    <div class="logo">
        <span class="logo-icon">🛒</span>
        <span class="logo-text">JSP SHOP</span>
    </div>

    <h2>Admin Login</h2>

    <?php if($error): ?>
        <p class="error">❌ <?php echo $error; ?></p>
    <?php endif; ?>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <div class="password-box">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="toggle-pass" onclick="togglePassword()">👁</span>
        </div>

        <button type="submit" name="login">Login</button>

    </form>

</div>

<script>
function togglePassword(){
    const pass = document.getElementById("password");
    if(pass.type === "password"){
        pass.type = "text";
    } else {
        pass.type = "password";
    }
}
</script>

</body>
</html>