<?php
include 'config.php';
$deleteId = $_GET['deleteId'];
$query = "delete from students where id = $deleteId";
mysqli_query($connection, $query);

?>
