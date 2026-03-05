<?php

$dbname = "immo_cash";
$serveur= "localhost";
$login ="root";
$pass="";

try{$connexion = new PDO("mysql:host=$serveur;dbname=$dbname",$login,$pass);
$connexion->SetAttribute(PDO::ATTR_ERRMODE , PDO::ERRMODE_EXCEPTION);

}
catch(PDOException $e){
    echo 'erreur : '.$e->getMessage();
}

?>