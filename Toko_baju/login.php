<!DOCTYPE html>
<html>
<head>
<title>Login - TokoBaju👕👔</title>

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:Arial, Helvetica, sans-serif;
}

/* BACKGROUND */
body{
height:100vh;
display:flex;
justify-content:center;
align-items:center;
background:linear-gradient(135deg, #1a1a1a 0%, #ffffff 100%);
}

/* CARD LOGIN */
.login-box{
background:white;
padding:40px;
border-radius:10px;
width:320px;
box-shadow:0 10px 25px rgba(0,0,0,0.2);
text-align:center;
}


.login-box h2{
margin-bottom:20px;
}


.input-box{
margin-bottom:15px;
text-align:left;
}

.input-box label{
font-size:14px;
}

.input-box input{
width:100%;
padding:10px;
margin-top:5px;
border-radius:5px;
border:1px solid #ccc;
}


.login-btn{
width:100%;
padding:10px;
background:#111;
border:none;
color:white;
border-radius:5px;
cursor:pointer;
font-size:16px;
box-shadow:0 4px 12px rgba(0,0,0,0.2);
}

.login-btn:hover{
background:#000;
transform:translateY(-2px);
}

.footer{
margin-top:15px;
font-size:13px;
color:gray;
}

</style>

</head>

<body>

<div class="login-box">

<h2>Login Vinstage👕</h2>

<form action="proses_login.php" method="POST">

<div class="input-box">
<label>Username</label>
<input type="text" name="username" required>
</div>

<div class="input-box">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button type="submit" class="login-btn">Login</button>

</form>

<div class="footer">
© 2025 TokoBaju
</div>

</div>

</body>
</html>