<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: ../loginAdmin.html");
    exit();
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Bienvenido Administrador</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../css/estilos.css?v=1.2">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom px-3 py-2">
        <div class="container-fluid">
            <h3 class="mx-auto">Bienvenido al modo Administrador de la Casa Alivio del Sufrimiento</h3>
        </div>
    </nav>

    <div class="container text-center mt-5">
        <h1 class="display-4">¡Hola, <?php echo $_SESSION['usuario']; ?>!</h1>
        <p class="lead">Has iniciado sesión correctamente como administrador.</p>
        <a href="logout.php" class="btn btn-danger mt-4">Cerrar sesión</a>
    </div>
</body>
</html>