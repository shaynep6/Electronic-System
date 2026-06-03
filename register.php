<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
<title>JSP SHOP - Register</title>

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

/* CONTAINER */
.container{
    background:#1e293b;
    padding:30px;
    border-radius:15px;
    width:350px;
    box-shadow:0 10px 30px rgba(0,0,0,0.5);
    text-align:center;
}

/* LOGO */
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

/* FORM FIX */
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
    box-sizing:border-box; /* 🔥 FIX SA ALIGNMENT */
}

/* PASSWORD BOX */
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

/* LINKS */
a{
    color:#38bdf8;
    text-decoration:none;
}
p{
    margin-top:15px;
}
.error{color:#f87171;}
</style>
</head>

<body>

<div class="container">

    <div class="logo">
        <span class="logo-icon">🛒</span>
        <span class="logo-text">JSP SHOP</span>
    </div>

    <h2>Register</h2>

    <form method="POST">

        <input type="text" name="username" placeholder="Username" required>

        <input type="email" name="email" placeholder="Email" required>

        <!-- 🔥 PASSWORD WITH SHOW/HIDE -->
        <div class="password-box">
            <input type="password" id="password" name="password" placeholder="Password" required>
            <span class="toggle-pass" onclick="togglePassword()">👁</span>
        </div>

        <button type="submit" name="register">Create Account</button>

    </form>

    <p>Already have an account? <a href="login.php">Go to Login</a></p>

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

<?php
if(isset($_POST['register'])){
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO users (username,email,password) VALUES (?,?,?)");
    $stmt->bind_param("sss", $username, $email, $password);

    if($stmt->execute()){
        header("Location: login.php?registered=1");
        exit;
    } else { 
        echo "<p class='error'>❌ Error: ".$conn->error."</p>"; 
    }
}
?>

</body>
</html>