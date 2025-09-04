<?php 
require_once "./connection/db.php";
session_start(); 
session_destroy();
$_SESSION["message"] = "logged out";
header("Location: index.php");