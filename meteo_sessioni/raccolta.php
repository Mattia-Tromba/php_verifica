<?php
session_start();

if(isset($_POST["citta"]) && isset($_POST["tmin"]) && isset($_POST["tmax"])){

    $citta = $_POST["citta"];
    $tmin = $_POST["tmin"];
    $tmax = $_POST["tmax"];

    if(!isset($_SESSION["temperature"])){
        $_SESSION["temperature"] = array();
    }

    $_SESSION["temperature"][$citta] = array(
        "tmin" => $tmin,
        "tmax" => $tmax
    );
}

echo "<h3>Dati salvati correttamente!</h3>";
echo "<a href='index.php'>Inserisci altri dati</a><br><br>";
echo "<a href='analisi.php'>Vai all'analisi</a>";
?>