
<!DOCTYPE html>
<html>
  <head>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<h2>Contact Us</h2>

<form action="tasks.php" method = "POST">
  <label > Name:</label><br>
  <input type="text"  name="username"><br><br>

  <label  >Email:</label><br>
  <input type="email"  name="email"><br><br>

  <label >Subject:</label><br>
  <input type="int"  name="subject"><br><br>

<label >Message:</label><br>
  <input type="text"  name="message"><br><br>

 
 <input type="hidden" name="action" value="reg">
  <input  type="submit" value="Submit">
</form> 


</body>
</html>


