<?php

$users = json_decode(file_get_contents('users.json'), true);

$libero = true;

if (isset($_POST['username'], $_POST['password'])) {
        foreach ($users as $user) {
            if ($user['username'] === $_POST['username']) {
                $libero = false;
                exit;
            }
        }
    }

if ($libero) {
    echo "registrazione completata";
    $adduser = [
        'username' => $_POST['username'],
        'password' => $_POST['password']
    ];
    file_put_contents('users.json', json_encode(array_merge($users, [$adduser])));
} else {
    echo "utente già esistente";
    header("Location: signup.html");
    exit;
}
header("Location: login.php");