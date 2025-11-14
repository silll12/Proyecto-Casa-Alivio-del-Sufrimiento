<?php
session_start();

// Conexión a la base de datos
$conexion = mysqli_connect("localhost", "root", "", "sistema_admin");
mysqli_set_charset($conexion, "utf8");

// Verificar conexión
if (!$conexion) {
    die("Error en la conexión: " . mysqli_connect_error());
}

mysqli_begin_transaction($conexion);

try {
    // Obtener datos del formulario
    $usuario = $_POST['usuario'];
    $pwd = $_POST['pwd'];

    // Consulta SQL con el campo correcto: 'password'
    $consulta = "SELECT * FROM administradores WHERE usuario='$usuario'";
    $resultado = mysqli_query($conexion, $consulta);

    if (mysqli_num_rows($resultado) == 1) {
        $admin = mysqli_fetch_array($resultado);
        $pwdGuardada = $admin['password'];

        if ($pwdGuardada === $pwd) {
            $_SESSION['usuario'] = $usuario;
            header("Location: adminBienvenida.php");
            exit();
        } else {
            throw new Exception("Usuario o contraseña incorrectos");
        }
    } else {
        throw new Exception("Usuario o contraseña incorrectos");
    }

} catch (Exception $e) {
    mysqli_rollback($conexion);
    echo "<!DOCTYPE html>
    <html lang='es'>
    <head>
        <meta charset='UTF-8'>
        <title>Ha ocurrido un error</title>
        <link href='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css' rel='stylesheet'>
        <link rel='stylesheet' href='../css/estilos.css?v=1.2'>
        <link rel='icon' href='../imgs/icono.ico'>
    </head>
    <body>
        <nav class='navbar navbar-expand-lg navbar-custom px-3 py-2'>
            <div class='container-fluid'>
                <a class='navbar-brand' href='https://www.ipn.mx/' target='_blank'>
                    <img src='../imgs/logotipo_ipn.png' alt='Instituto Politécnico Nacional'>
                </a>
                <h3>¡Ups! Algo salió mal :(</h3>
                <a class='navbar-brand' href='https://www.escom.ipn.mx/' target='_blank'>
                    <img src='../imgs/escudoESCOM.png' alt='Escuela Superior de Cómputo' style='height: 45px;'>
                </a>
            </div>
        </nav>
        <br><br><br><br><br><br>
        <div>
            <div class='alert alert-danger w-50 mx-auto' role='alert'>
                <h4 class='alert-heading'>Ocurrió un error</h4>
                <hr>
                <p class='mb-3'><strong>Error: </strong> {$e->getMessage()}</p>
            </div>
        </div>
        <footer class='bg-light text-center text-lg-start mt-5'>
            <div class='text-center p-3 piePagina'>
                <strong>© 2024 Escuela Superior de Cómputo</strong>
                <a href='https://www.escom.ipn.mx' class='ms-3 navbar-brand' target='_blank'>Página oficial ESCOM</a>
                <a href='https://maps.app.goo.gl/cci6T1WzhctvoGdB8' class='ms-3 navbar-brand' target='_blank'>¿Cómo llegar?</a>
                <a href='https://www.facebook.com/escomipnmx' class='ms-3 navbar-brand' target='_blank'>Facebook</a>
                <a href='https://x.com/escomunidad' class='ms-3 navbar-brand' target='_blank'>X</a>
            </div>
        </footer>
        <script src='https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js'></script>
    </body>
    </html>";
} finally {
    if (isset($resultado)) {
        mysqli_free_result($resultado);
    }
    mysqli_close($conexion);
}
?>