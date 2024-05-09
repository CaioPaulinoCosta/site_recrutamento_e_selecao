<?php

$dbName = "patr6714_patriciapaulino_rh";
$dbHost = "localhost";
$dbUser = "patr6714_pprh";
$dbpass = "Kd4HHaONVa9q";

/* Conecta ao banco de dados */
$conn = new PDO("mysql:dbname=". $dbName .";host=". $dbHost, $dbUser, $dbpass);

// Mostra erros do PDO
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
?>