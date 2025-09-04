
<?php
require_once 'connection/db.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "GET") {
    $name = $_SESSION['name'];
    $email = $_SESSION['email'];

}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile</title>
    <link rel="stylesheet" href="asset/style/header.css">
<link rel="stylesheet" href="asset/style/profile.css?v=2.0">
</head>

<body>
    <?php include 'layout/header.php'; ?>

    <div class="profile-info">
        <h1>Profile</h1>
        <div class="info">
            <input type="text" value="<?php echo $name; ?>"  disabled>
            <input type="email" value="<?php echo $email; ?>" disabled>
        </div>
    </div>
</body>
</html>
