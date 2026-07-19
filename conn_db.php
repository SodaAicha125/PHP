<?php
//Connexion et sélection de la source de données
$server="localhost";
$user="userbanque";
$pwd="passer";
$db="banque_db";

//mysqli_connect(host, username, password, dbname)
$conn=mysqli_connect($server,$user,$pwd,$db);
?>