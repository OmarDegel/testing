<?php
require_once 'connection/db.php';
?>
<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO `users`(`name`, `email`, `password`) VALUES ('$name','$email','$password')";
    $result = mysqli_query($conn, $sql);
    if ($result) {
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION["message"] = "registered success";
        header("Location: index.php");
    } else {
        $_SESSION["message"] = "registered failed";
        header("Location: index.php");
    }


}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lab 7</title>
</head>
    <link rel="stylesheet" href="asset/style/header.css">
    <link rel="stylesheet" href="asset/style/form.css">

<body>
        <?php include 'layout/header.php'; ?>

    <div class="form">
        <h2>Register</h2>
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

</html>