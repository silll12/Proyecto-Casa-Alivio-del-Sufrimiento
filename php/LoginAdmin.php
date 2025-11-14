<?php
session_start();

// Conexión a la base de datos
$conexion = new mysqli("localhost", "root", "", "sistema_admin");
if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

// Obtener datos del formulario
$usuario = $_POST['usuario'];
$pwd = $_POST['pwd'];

// Consulta directa sin hash
$sql = "SELECT * FROM administradores WHERE usuario='$usuario' AND password='$pwd'";
$resultado = $conexion->query($sql);

if ($resultado->num_rows === 1) {
    $_SESSION['admin'] = $usuario;
    header("Location: ../adminDashboard.html");
    exit();
} else {
    echo "<script>alert('Usuario o contraseña incorrectos'); window.location.href='../loginAdmin.html';</script>";
}

$conexion->close();
?>