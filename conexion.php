<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "el_scriptorium";

try {
    $conexion = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conexion->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    echo "Error crítico en la conexión: " . $e->getMessage();
    die();
}
?>