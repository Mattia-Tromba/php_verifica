<?php
session_start();
$citta = array(
    "Perugia",
    "Roma",
    "Milano",
    "Torino",
    "Napoli",
    "Ancona",
    "Palermo",
    "Sassari",
    "Bologna",
    "Trento"
);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Inserimento Temperature</title>
</head>
<body>

<h2>Inserisci le temperature</h2>

<form action="raccolta.php" method="post">
    <label>Città:</label>
    <select name="citta">
        <?php
        foreach($citta as $c){
            echo "<option value='$c'>$c</option>";
        }
        ?>
    </select><br><br>

    <label>Temperatura minima:</label>
    <input type="number" name="tmin" required><br><br>

    <label>Temperatura massima:</label>
    <input type="number" name="tmax" required><br><br>

    <input type="submit" value="Inserisci">
</form>

<br>
<a href="analisi.php">Vai all'analisi finale</a>

</body>
</html>