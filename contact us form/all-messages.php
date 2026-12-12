<?php
include 'config.php';
$query = "select * from messages";
$result = mysqli_query($connection, $query);
 $rows = mysqli_num_rows($result);
if ($rows == 0){
    echo "No messages available";
}
else {
   echo "total messages: $rows" ;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <table>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Subject</th>
            <th>Message</th>
           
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
            <td><?php echo $data['subject']; ?></td>
            <td><?php echo $data['message']; ?></td>
            
        </tr>
        <?php } ?>
    </table>
</body>
</html>