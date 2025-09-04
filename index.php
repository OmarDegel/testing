<?php
require_once 'connection/db.php';
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>lab 7</title>
</head>
<link rel="stylesheet" href="asset/style/header.css">
<link rel="stylesheet" href="asset/style/index.css">

<body>
    <?php include 'layout/header.php'; ?>
    <?php if(isset($_SESSION['message'])): ?>
    <p class="message"><?php echo $_SESSION["message"]; ?></p>
    <?php endif; ?>
</body>
<script>
    setTimeout(() => {
        document.querySelector(".message").style.display = "none";
    }, 2000);
    <?php unset($_SESSION['message']); ?>
</script>
</html>