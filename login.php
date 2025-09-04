<?php
require_once 'connection/db.php';
session_start();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];

    $sql = "SELECT * FROM `users` WHERE email='$email' ";
    $result = mysqli_query($conn, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        if(password_verify($_POST['password'], $data['password']) ){
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            $_SESSION["message"] = "logged in success";
            header("Location: index.php");
        }else{
            $_SESSION["message"] = "password not match";
            header("Location: index.php");
        }
    } else {
        $_SESSION["message"] = "cant find user";
        header("Location: index.php");
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="asset/style/header.css">
    <link rel="stylesheet" href="asset/style/form.css">

</head>

<body>

    <body>
        <?php include 'layout/header.php'; ?>

        <div class="form">
            <h2>log in</h2>
            <form action="" method="post">
                <div class="form-group">
                    <label for="name">Name</label>
                    <input type="text" name="name" required>
                </div>
                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" name="email" required>
                </div>
                <div class="form-group">

                    <label for="password">Password</label>
                    <input type="password" name="password" required>
                </div>
                <button type="submit">Submit</button>
            </form>
        </div>
    </body>
</body>

</html>