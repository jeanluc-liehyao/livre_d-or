<?php
$host = "localhost";
$user = "root";
$pass = "root";
$db = "livreor";

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} 
catch (PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
