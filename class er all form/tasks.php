<?php
session_start();
include 'config.php';
$action = $_POST['action'] ?? '';
$email = $_SESSION['email']??'';

if ($action == 'reg') {
$name = $_POST ['username'] ?? '';
$email = $_POST ['email'] ?? '';
$password = $_POST['pass'];
$hashed = password_hash($password,PASSWORD_BCRYPT);
$phone = $_POST ['phone'] ?? '';
$gender = $_POST ['gender'] ?? '';
$department = $_POST ['dept'] ?? '';
$role = $_POST['role'] ?? '';
$query = "insert into students(name,email,password,phone,gender,department,role) values ('$name', '$email', '$hashed', '$phone','$gender','$department','$role')";
mysqli_query($connection, $query);
  $status = "Registration successful";
    header("location:register.php?info={$status}");

} 
elseif ($action == 'login'){
   $email = $_POST['email'] ?? "";
    $pass  = $_POST['pass'] ?? "";

    if ($email !="" && $pass != ""){
$query = "select * from students where email = '$email'";
$result = mysqli_query($connection,$query);
$total_row = mysqli_num_rows($result);
    
    
if ($total_row > 0){
    $data = mysqli_fetch_assoc($result);


 if (password_verify($pass, $data['password'])) {
                $_SESSION['username'] = $data['name'];
                $_SESSION['id'] = $data['id'];
                 $_SESSION['role'] = $data['role'];
    header("location:all-users.php");
}
else{
    echo "Incorrect email or password";
}
}
else {
    echo "No user is registered in this email";
}
    }
else {
        echo "Email or  password is empty";
    }
}
else if ($action == 'edit'){
  $uname =  $_POST['name'];
    $email = $_POST['email'];
     $userId = $_POST['user-id'];
     $query = "update students set name ='$uname', email = '$email' where id = '$userId'";
   $response =  mysqli_query($connection,$query);
     if($userId == $_SESSION['id']){
        $_SESSION['username'] == $uname;
     }
     if($response) {
        header("location:all-users.php");
    }

}
else if ($action == "forget_password") {

    $email = $_POST['email'] ?? '';

    $query = "SELECT * FROM students WHERE email='$email'";
    $result = mysqli_query($connection, $query);

    if (mysqli_num_rows($result) > 0) {

        $_SESSION['reset_email'] = $email;

        header("location:reset_password.php");
        exit();

    } else {
        echo "Email is not registered";
    }
}



else if ($action == 'reset_password') {

    $email = $_SESSION['reset_email'] ?? '';
    $password = $_POST['pass'] ?? '';

    if ($email != '' && $password != '') {

        $hashed = password_hash($password, PASSWORD_BCRYPT);

        $query = "UPDATE students
                  SET password='$hashed'
                  WHERE email='$email'";

        $result = mysqli_query($connection, $query);

        if ($result) {

            unset($_SESSION['reset_email']);

            header("location:login.php");
            exit();

        } else {
            echo "Password update failed";
        }

    } else {
        echo "Email or password is empty";
    }
}