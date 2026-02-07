<?php
session_start();
$conn = mysqli_connect("localhost", "root", "", "task_manager1");
if (!$conn) die("Database Error");
?>
