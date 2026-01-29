<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "ecommerce-php";
//connexion a la base de donnees
$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connexion echouer: " . $conn->connect_error);
}
?>