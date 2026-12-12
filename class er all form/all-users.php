<?php
session_start();
 if (! $_SESSION['id']) {
    header('location:login.php');
    return;
    }
include 'config.php';
$loggedin_id = $_SESSION['id'];
$query = "select * from students where id !=$loggedin_id";
$result = mysqli_query($connection, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
        if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
            echo '<h1 style="color: red;">Admin</h1>';
        } else {
            echo '<h1 style="color: green;">User</h1>';
        }
    ?>
    <?php
    if (isset($_SESSION ['username']))
    {
        ?>
<h2>Welcome <?php echo $_SESSION['username'];?></h2>
<a href ="logout.php">Log Out </a>
   <?php } ?>
    
    <table>
        
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Password</th>
            <th>Phone</th>
            <th>Gender</th>
            <th>Department</th>
        
            <?php if ($_SESSION ['role'] && $_SESSION ['role'] != 'user'){?>
            <th>Actions</th>
<?php } ?>
        </tr>
        <?php
        $rows = mysqli_num_rows($result);
        for ($i = 0; $i < $rows; $i++) {
           $data= mysqli_fetch_assoc($result);
        ?>
        <tr>
            <td><?php echo $data['id']; ?></td>
            <td><?php echo $data['name']; ?></td>
            <td><?php echo $data['email']; ?></td>
            <td><?php echo $data['password']; ?></td>
            <td><?php echo $data['phone']; ?></td>
            <td><?php echo $data['gender']; ?></td>
            <td><?php echo $data['department']; ?></td>
            <?php if ($_SESSION['role'] && $_SESSION['role'] != 'user'){?>
            <td>
                <a href="edit.php?editId=<?php echo $data['id']?>">Edit</a>
                <a href="delete.php?deleteId=<?php echo $data['id']?>">Delete</a>
            </td>
            <?php } ?>
        </tr>
        <?php } ?>
    </table>
</body>
</html>