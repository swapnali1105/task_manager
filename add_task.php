<?php
include 'config.php';
$title=$_POST['title'];
$user=$_SESSION['user_id'];
mysqli_query($conn,"INSERT INTO tasks VALUES(NULL,$user,'$title','Pending',NOW())");
header("Location: dashboard.php");
