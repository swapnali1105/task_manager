<?php
include 'config.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $res = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    $user = mysqli_fetch_assoc($res);

    if ($user && password_verify($password,$user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: dashboard.php");
    }
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background: linear-gradient(135deg,#43cea2,#185a9d);
    min-height:100vh;
    display:flex;
    align-items:center;
}
.card{
    border:none;
    border-radius:15px;
}
.btn-success{
    border-radius:10px;
}
</style>
</head>

<body>
<div class="container">
<div class="row justify-content-center">
<div class="col-md-4">
<div class="card shadow p-4">

<h3 class="text-center mb-3">Login</h3>
<form method="POST">
<input class="form-control mb-3" name="email" type="email" placeholder="Email" required>
<input class="form-control mb-3" name="password" type="password" placeholder="Password" required>
<button class="btn btn-success w-100">Login</button>
</form>

</div>
</div>
</div>
</div>
</body>
</html>
