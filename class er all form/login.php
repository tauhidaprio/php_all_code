<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="form-page">
    <h2>Log In</h2>

    <form action="tasks.php" method="POST">
        <input type="hidden" name="action" value="login">

        <div class="form-group">
            <label>Email:</label><br>
            <input type="email" name="email" placeholder="Enter your Email" required><br>
        </div>

        <div class="form-group">
            <label>Password:</label><br>
            <input type="password" name="pass" placeholder="Enter your Password" required><br><br>
        

        <input class="btn" type="submit" value="Submit">
</div>
        <p class="form-footer"><a href="forget_password.php">Forgot Password?</a></p>
    </form>
</div>
