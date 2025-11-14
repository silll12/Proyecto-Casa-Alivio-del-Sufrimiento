<?php
    session_start();
    if(!isset($_SESSION['boleta'])){
        header("Location: ../loginAcuse.html");
        exit();
    }
    $conexion=mysqli_connect("localhost", "root", "", "lockscom");
    mysqli_set_charset($conexion, "utf8");
    if($conexion->connect_error)
        die("Error en la conexión: " . $conexion->connect_error);
    echo "<link rel='stylesheet' href='../css/estilos.css?v=1.0'>";
    mysqli_begin_transaction($conexion);
    try{
        $boleta=$_SESSION['boleta'];
        $tipoTramite=$_SESSION['tipoTramite'];
        $rutaPago="";
        $carpetaDestino="pagos/";
        if(!is_dir($carpetaDestino) && !mkdir($carpetaDestino, 0755, true))
        die("<br><strong class='errorPHP'>Error al crear la carpeta de destino.</strong>");

        if(isset($_FILES['pago']) && $_FILES['pago']['error']===UPLOAD_ERR_OK){
            $pagoNombreTmp=$_FILES['pago']['tmp_name'];
            $nombrePago=$boleta."-pago.pdf";
            $rutaPago=$carpetaDestino.$nombrePago;
            if(!move_uploaded_file($pagoNombreTmp, $rutaPago))
                throw new Exception("Error al mover el archivo de comprobante de pago.");
        }
        else
            throw new Exception("No se ha recibido el archivo de comprobante de pago.");

        $consulta="SELECT*FROM alumno WHERE rutaComprobantePago='$rutaPago'";
        $resultado=mysqli_query($conexion, $consulta);
        if(mysqli_num_rows($resultado)>0)
            throw new Exception("Error: Ya has subido tu comprobante de pago.");
        
        $modificacion="UPDATE alumno SET rutaComprobantePago='$rutaPago' WHERE boleta='$boleta'";
        if(!mysqli_query($conexion, $modificacion))
            throw new Exception("Error al insertar datos del alumno: " . mysqli_error($conexion));

        $actualizarSolicitud="UPDATE solicitud SET estatus='Asignado' WHERE alumno='$boleta'";
        if(!mysqli_query($conexion, $actualizarSolicitud))
            throw new Exception("Error al modificar solicitud: " . mysqli_error($conexion));

        mysqli_commit($conexion);

        if($tipoTramite=='primeraVez'){
            header("Location: acuerdoUsoLockerGenerarAcuse.php");
            exit();
        }
        elseif($tipoTramite=='renovacion'){
            header("Location: acuerdoUsoLockerGenerarAcuseCheck.php");
            exit();
        }
    }
    catch(Exception $e){
        mysqli_rollback($conexion);
        echo '<!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Ha ocurrido un error</title>
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
            <link rel="stylesheet" href="../css/estilos.css?v=1.2">
            <link rel="icon" href="../imgs/icono.ico">
        </head>
        <body>
            <nav class="navbar navbar-expand-lg navbar-custom px-3 py-2">
                <div class="container-fluid">
                    <a class="navbar-brand" href="https://www.ipn.mx/" target="_blank">
                        <img src="../imgs/logotipo_ipn.png" alt="Instituto Politécnico Nacional" title="Instituto Politécnico Nacional">
                    </a>
                    <h3>¡Ups! Algo salió mal :(</h3>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <a class="navbar-brand" href="https://www.escom.ipn.mx/" target="_blank">
                        <img src="../imgs/escudoESCOM.png" alt="Escuela Superior de Cómputo" title="Escuela Superior de Cómputo" style="height: 45px;">
                    </a>
                </div>
            </nav>
            <br><br><br><br><br><br>
            <div>
                <div class="alert alert-danger w-50 mx-auto" role="alert">
                    <h4 class="alert-heading">Ocurrió un error</h4>
                    <hr>
                    <p class="mb-3"><strong>Error: </strong> '.$e->getMessage().'</p>
                </div>
            </div>
            <div class="footer">
                <footer class="bg-light text-center text-lg-start mt-5">
                    <div class="text-center p-3 piePagina">
                        <strong>© 2024 Escuela Superior de Cómputo</strong>
                        <a href="https://www.escom.ipn.mx" class="ms-3 navbar-brand" target="_blank">Página oficial ESCOM</a>
                        <a href="https://maps.app.goo.gl/cci6T1WzhctvoGdB8" class="ms-3 navbar-brand" target="_blank">¿Cómo llegar?</a>
                        <a href="https://www.facebook.com/escomipnmx" class="ms-3 navbar-brand" target="_blank">Facebook</a>
                        <a href="https://x.com/escomunidad" class="ms-3 navbar-brand" target="_blank">X</a>
                    </div>
                </footer>
            </div>
            <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
        </body>
        </html>';
    }
    finally{
        mysqli_close($conexion);
    }
?>