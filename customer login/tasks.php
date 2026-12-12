<?php
include 'config.php';
$action = $_POST['action']??'';
echo $action;
if ($action == 'reg') {
$name = $_POST ['name'] ??'';
$password = $_POST ['pass']??'';
$query = "insert into customers(name,password) values ('$name','$password')";
mysqli_query ($connection, $query);
header ("location:register.php");
}
?>