<?php

session_start();
include 'db.php';

$user_id = $_SESSION['user_id'];

$title = $_POST['title'];
$description = $_POST['description'];

$sql = "INSERT INTO tasks
(user_id,title,description)
VALUES
('$user_id','$title','$description')";

mysqli_query($conn, $sql);

header("Location: dashboard.php");

?>