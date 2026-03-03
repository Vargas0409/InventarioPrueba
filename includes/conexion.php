<?php
$host = "localhost";
$db = "inventarioprueba";
$user = "root";
$pass = ""; // Cambiar por contraseña personal 

try {
    $conn = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // echo "Conexión exitosa";
} catch(PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>