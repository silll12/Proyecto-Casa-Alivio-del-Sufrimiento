<?php
session_start();

// Verificar si el usuario ha iniciado sesión
if (!isset($_SESSION['admin'])) {
    // Si no hay sesión, redirige al login
    header("Location: loginAdmin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel del Administrador</title>
    <link rel="stylesheet" href="css/estilos.css">
    <link rel="icon" href="imgs/LogoChido.png">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom px-3 py-2">
        <div class="container-fluid">
            <a class="navbar-brand" href="https://www.ipn.mx/" target="_blank">
                <img src="imgs/LogoChido.png" alt="IPN">
            </a>
            <h3>Panel del Administrador</h3>
        </div>
    </nav>

    <div class="container mt-5">
        <h1 class="text-center">¡Bienvenido, <?php echo $_SESSION['admin']; ?>!</h1>
        <p class="text-center">Has iniciado sesión correctamente.</p>
        <div class="text-center mt-4">
            <a href="php/logout.php" class="btn btn-danger">Cerrar sesión</a>
        </div>
    </div>

    <footer class="bg-light text-center text-lg-start mt-5">
        <div class="text-center p-3 piePagina">
            <strong>© 2024 Escuela Superior de Cómputo</strong>
        </div>
    </footer>
</body>
</html>