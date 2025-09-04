<?php
session_start();

require_once './connection/db.php';

if ($_SERVER["REQUEST_METHOD"] === 'POST') {
    $id = $_POST['id'];
    $user = "SELECT * FROM `users` WHERE id=$id";
    $userQuery = mysqli_query($conn, $user);
    $user = mysqli_fetch_assoc($userQuery);
    if ($user == null) {
        $_SESSION["message"] = "user not found";
    } else {
        if ($user['name'] == $_SESSION['name']) {
            $_SESSION["message"] = "you can't delete yourself";
        } else {
            $query = "DELETE FROM `users` WHERE id=$id";
            $result = mysqli_query($conn, $query);
            if ($result) {
                $_SESSION["message"] = "deleted success";
                header("Location: index.php");
                
            } else {
                $_SESSION["message"] = "deleted failed";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delete User</title>
    <link rel="stylesheet" href="asset/style/index.css">
    <link rel="stylesheet" href="asset/style/form.css">
    <link rel="stylesheet" href="asset/style/header.css">
</head>

<body>

    <?php include 'layout/header.php'; ?>

    <?php if (isset($_SESSION['message'])): ?>
        <p class="message"><?php echo $_SESSION['message']; ?></p>
        <?php unset($_SESSION['message']); ?>
    <?php endif; ?>

    <div class="form">
        <h2>Delete</h2>
        <form action="" method="post">
            <div class="form-group">
                <label for="id">ID</label>
                <input type="number" name="id" required>
            </div>
            <button type="submit">Submit</button>
        </form>
    </div>

    <script>
        setTimeout(() => {
            document.querySelector(".message").style.display = "none";
        }, 2000);
    </script>

</body>

</html>