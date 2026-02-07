<?php
include 'config.php';
if(!isset($_SESSION['user_id'])) header("Location: login.php");

$user_id = $_SESSION['user_id'];
$tasks = mysqli_query($conn,"SELECT * FROM tasks WHERE user_id=$user_id");
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f4f6f9;
}
.card{
    border-radius:15px;
}
.badge-pending{ background:#ffc107; }
.badge-progress{ background:#0dcaf0; }
.badge-done{ background:#198754; }
</style>
</head>

<body>
<div class="container mt-5">

<div class="d-flex justify-content-between mb-3">
<h3>My Tasks</h3>
<a href="logout.php" class="btn btn-danger">Logout</a>
</div>

<div class="card p-3 shadow mb-4">
<form action="add_task.php" method="POST" class="d-flex gap-2">
<input name="title" class="form-control" placeholder="Enter new task..." required>
<button class="btn btn-primary">Add</button>
</form>
</div>

<div class="card shadow p-3">
<table class="table align-middle">
<tr>
<th>Task</th>
<th>Status</th>
<th>Actions</th>
</tr>

<?php while($task=mysqli_fetch_assoc($tasks)){ ?>
<tr>
<td><?= $task['title'] ?></td>

<td>
<form action="update_status.php" method="POST">
<input type="hidden" name="id" value="<?= $task['id'] ?>">
<select name="status" onchange="this.form.submit()" class="form-select">
<option <?= $task['status']=='Pending'?'selected':'' ?>>Pending</option>
<option <?= $task['status']=='In-progress'?'selected':'' ?>>In-progress</option>
<option <?= $task['status']=='Done'?'selected':'' ?>>Done</option>
</select>
</form>
</td>

<td>
<a href="edit_task.php?id=<?= $task['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
<a href="delete_task.php?id=<?= $task['id'] ?>" class="btn btn-danger btn-sm">Delete</a>
</td>
</tr>
<?php } ?>

</table>
</div>

</div>
</body>
</html>
