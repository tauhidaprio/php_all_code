<?php
$sts = $_GET['info']??'';
?>
<!DOCTYPE html>
<html>
  <head>
<link rel="stylesheet" href="assets/style.css">
</head>
<body>
  <div class = "form-page">
<h2>Registration Form</h2>
<h1  class="alert"><?php echo $sts;?></h1>
<form action="tasks.php" method = "POST">
  <div class="form-group"><label > Name:</label><br>
  <input type="text"  name="username" placeholder="Enter your Full Name" require><br><br>

  <label  >Email:</label><br>
  <input type="email"  name="email" placeholder="Enter your Email" require><br><br>
<label >Password:</label><br>
  <input type="password"  name="pass" placeholder="Enter your Password" require><br><br>
  <label >Phone:</label><br>
  <input type="int"  name="phone" placeholder="Enter your Phone"><br><br>

<label >Gender:</label><br>
  <input type="text"  name="gender" placeholder="Enter your Gender"><br><br>

  <label >Department:</label><br>
  <input type="text"  name="dept" placeholder="Enter your Department"><br><br>
  <label >Role:</label><br>
<div class="form-group"> <select name = "role">
  <option value = "user">user </option>
   <option value = "admin">Admin </option><br><br> 
   </div>
 <input type="hidden" name="action" value="reg"><br><br>
  <input class="btn" type="submit" value="Submit"><br><br>

  <p class="form-footer">Already have an account? <a href="login.php">Login now</a></p>
</div>
</form> 


</body>

</html>


