<?php

session_start();

$users = json_decode(file_get_contents('users.json'), true);

$acc = false;
if (isset($_POST['username'], $_POST['password'])) {
foreach ($users as $user) {
        if ($user['username'] === $_POST['username'] && $user['password'] === $_POST['password']) {
            echo "accesso riuscito";
            echo "<p><a href='dashboard.php'>Vai alla dashboard</a>";
            $_SESSION["username"]=$_POST["username"];
            $acc = true;
            break;
        }
    }
}

if (!$acc) {
    echo "accesso negato";
    exit;
}

if (isset($_POST["ricordami"])){
    foreach ($users as $user) {
        if ($user['username'] === $_POST['username'] && $user['password'] === $_POST['password']) {

            setcookie("username", $user['username'], time()+36000, "/");
            setcookie("password", $user['password'], time()+36000, "/");

            echo "<p>cookie salvati correttamente";
            echo "<p><a href='dashboard.php'>Vai alla dashboard</a>";
            $_SESSION["username"]=$_POST["username"];
            exit;
        }
    }
}

exit;