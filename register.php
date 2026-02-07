<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    mysqli_query($conn, "INSERT INTO users VALUES (NULL,'$name','$email','$password')");
    header("Location: login.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#667eea,#764ba2);
    min-height:100vh;
    display:flex;
    align-items:center;
}
.card{
    border:none;
    border-radius:15px;
}
.form-control{
    border-radius:10px;
}
.btn-primary{
    background:#667eea;
    border:none;
    border-radius:10px;
}
</style>
</head>

<body>
<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow p-4">
<h3 class="text-center mb-3">Create Account</h3>

<form method="POST">
<input class="form-control mb-3" name="name" placeholder="Full Name" required>
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>

<button class="btn btn-primary w-100">Register</button>
<p class="text-center mt-3">
<a href="login.php">Already have an account?</a>
</p>
</form>

</div>
</div>
</div>
</div>
</body>
</html>
