<?php
// Datos de conexión
$host = "localhost";
$usuario = "root";
$contrasena = "";
$base_de_datos = "intg";

// Crear conexión
$conn = new mysqli($host, $usuario, $contrasena, $base_de_datos);

// Verificar conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Opcional: establecer codificación de caracteres
$conn->set_charset("utf8");
?>