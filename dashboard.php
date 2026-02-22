<?php

session_start();

if(!isset($_SESSION["username"])){
    header("Location: login.php");
    exit;
} else{
    echo "Benvenuto, " . $_SESSION["username"] . "!";
}