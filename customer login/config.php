<?php
$db_host = 'localhost';
$db_name = 'customer_login';
$db_password = '';
$db_user = 'root';
$connection = mysqli_connect ($db_host,$db_user,$db_password,$db_name);
if (!$connection){
    echo "not connected </br>";
}

?>
