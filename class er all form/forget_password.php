<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class="form-page">
    <h2>Forget Password</h2>
   

    <form action="tasks.php" method="POST">
        <div class="form-group">

        <label>Email:</label><br>
        <input type="email" name="email"  placeholder="Enter your Email" ><br><br>

        
        <input type="hidden" name="action" value="forget_password">



        <input class="btn" type="submit" value="Reset password"></div>
    </form>
   </div>

</body>
