<?php

$email = $_COOKIE['username'] ?? "";
$password = $_COOKIE['password'] ?? "";

?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <title>Login AJAX/PHP/JSON</title>
</head>
<body>
    <h2>Pagina di Login</h2>

    <form action="authenticate.php" method="post">
        <label for="username">Nome Utente:</label><br>
        <input type="text" id="username" name="username" required value="<?php echo $email; ?>"><br><br>
        <label for="password">Password:</label><br>
        <input type="password" id="password" name="password" required value="<?php echo $password; ?>"><br><br>
        <button type="submit">Accedi</button><br>
        Ricordami<input type="checkbox" name="ricordami">
    </form>
    <p>
        Non sei registrato? <a href="signup.html">Clicca qui per registrarti</a>.
    </p>
</body>
</html>