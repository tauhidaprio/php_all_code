<?php
include 'config.php';
$editId = $_GET['editId'] ??'';
$query = "select * from students where id='$editId' ";
$result = mysqli_query($connection, $query);
$data = mysqli_fetch_assoc($result);
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="assets/style.css">
</head>
<body>
<div class ="form-page">
    <h2>Edit your information</h2>


    <form action="tasks.php" method="POST">

<div class ="form-group">
        <label>Email:</label><br>
        <input type="email" name="email" value= "<?php echo $data['email']; ?>"><br><br>

        <label>Name:</label><br>
        <input type="text" name="name" value = "<?php echo $data['name']; ?>"><br><br>

        <input type="hidden" name="action" value="edit">
 <input type="hidden" name="user-id" value="<?php echo $data['id']; ?>">
        <input class ="btn" type="submit" value="Update">
        </div>
    </form>

</div>
</body>

</html>