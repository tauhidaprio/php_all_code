<?php
include 'config.php';
$action = $_POST['action'] ?? '';
echo $action;
if ($action == 'reg') {
$name = $_POST ['username'] ?? '';
$email = $_POST ['email'] ?? '';
$subject = $_POST ['subject'] ?? '';
$message = $_POST ['message'] ?? '';

$query = "insert into messages(name,email,subject,message) values ('$name', '$email', '$subject','$message')";
mysqli_query($connection, $query);
 
    header("location:register.php");

} 
elseif ($action == 'log in');
?>