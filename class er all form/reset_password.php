<?php
session_start();

// if (!isset($_SESSION['email'])) {
//     header("location:forget_password.php");
//     exit();
// }
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="form-page">
    <h2>Reset Password</h2>
   

    <form action="tasks.php" method="POST">
        
<div class="form-group">
        <label>New Password:</label><br>
        <input type="password" name="pass"  placeholder="Enter your Password"><br><br>

        
        <input type="hidden" name="action" value="reset_password">



        <input class ="btn" type="submit" value="Update"></div>
    </form>
   
</div>
</body>
