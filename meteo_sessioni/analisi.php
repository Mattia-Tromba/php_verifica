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

$temperature = isset($_SESSION["temperature"]) ? $_SESSION["temperature"] : array();

echo "<h2>Analisi Temperature</h2>";

echo "<h3>Città ordinate per temperatura massima decrescente:</h3>";

$ordinate = $temperature;

uasort($ordinate, function($a, $b){
    return $b["tmax"] - $a["tmax"];
});

foreach($ordinate as $nome => $valori){
    echo "$nome - Tmax: ".$valori["tmax"]."°C<br>";
}

echo "<h3>Città con minore escursione termica:</h3>";

$minEscursione = null;
$cittaMinEsc = array();

foreach($temperature as $nome => $valori){
    $escursione = $valori["tmax"] - $valori["tmin"];

    if($minEscursione === null || $escursione < $minEscursione){
        $minEscursione = $escursione;
        $cittaMinEsc = array($nome);
    } elseif($escursione == $minEscursione){
        $cittaMinEsc[] = $nome;
    }
}

if(count($cittaMinEsc) > 0){
    foreach($cittaMinEsc as $c){
        echo "$c (Escursione: $minEscursione)<br>";
    }
} else {
    echo "Nessun dato disponibile<br>";
}


echo "<h3>Città senza dati:</h3>";

foreach($citta as $nome){
    if(!isset($temperature[$nome])){
        echo "$nome<br>";
    }
}

?>