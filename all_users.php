<?php require_once 'connection/db.php'; 
session_start();

$query= "SELECT * FROM `users`";
$result = mysqli_query($conn, $query);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="asset/style/header.css">
</head>
<body>
    <?php include 'layout/header.php'; ?>
    <?php 
    if($result && mysqli_num_rows($result) > 0){
        while($row = mysqli_fetch_assoc($result)){
            echo "Name: " . $row['name'] . "<br>";
            echo "Email: " . $row['email'] . "<br>";
            echo "Password: " . $row['password'] . "<br>";
            echo "<hr>";
        }
    }else{
        echo "No users found.";
    }
    ?>
</body>
</html>