<?php
include 'config.php';
$id = $_GET['id'];

if($_SERVER["REQUEST_METHOD"]=="POST"){
    $title=$_POST['title'];
    mysqli_query($conn,"UPDATE tasks SET title='$title' WHERE id=$id");
    header("Location: dashboard.php");
}

$task = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM tasks WHERE id=$id"));
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
<div class="card p-4 shadow">
<h4>Edit Task</h4>

<form method="POST">
<input class="form-control mb-3" name="title" value="<?= $task['title'] ?>" required>
<button class="btn btn-primary">Update</button>
<a href="dashboard.php" class="btn btn-secondary">Cancel</a>
</form>

</div>
</div>
</body>
</html>
