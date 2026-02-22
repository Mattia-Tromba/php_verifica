<?php

session_start();

if(!isset($_SESSION["nome"])){
    $_SESSION["nome"]=array();
}

if(!isset($_SESSION["voto"])){
    $_SESSION["voto"]=array();
}

if(isset($_POST["nome"]) && isset($_POST["voto"])){
    $_SESSION["nome"][]=$_POST["nome"];
    $_SESSION["voto"][]=$_POST["voto"];
}

$tot=0;
$s=0;

foreach($_SESSION["voto"] as $v){
    $tot++;
    $s+=$v;
}

$m = $s/$tot;

echo "media: $m";

$max = $_SESSION["voto"][0];

foreach($_SESSION["voto"] as $v){
    if ($v > $max){
        $max = $v;
    }
}

$posizione = array_search($max, $_SESSION["voto"]);

$studente = $_SESSION["nome"][$posizione];

echo "<p>lo studente con voto massimo è $studente, con voto $max";