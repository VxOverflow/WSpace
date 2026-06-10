<?php
$host="localhost";
$dbname= "gestion_etudiants";
$username = "root";
$password = "";
try{

    $bdd = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $bdd->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE,PDO::FETCH_ASSOC);

}catch(Exception $e){
    echo "erreur de connexion à la base de données: $e-> getMessage()";
}
?>