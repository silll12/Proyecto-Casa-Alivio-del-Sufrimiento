<?php
    session_start();
    if (!isset($_SESSION['usuario'])){
        header("Location: ../loginAdmin.html");
        exit();
    }
    $conexion=mysqli_connect("localhost", "root", "", "lockscom");
    mysqli_set_charset($conexion, "utf8");

    if($conexion->connect_error)
        die("Error en la conexión: " . $conexion->connect_error);

    echo "<link rel='stylesheet' href='../css/estilos.css?v=1.0'>";

    mysqli_begin_transaction($conexion);
    try{
        $tipoTramite=$_POST['tipoTramite'];
        $nombre=$_POST['nombre'];
        $apellido1=$_POST['apellido1'];
        $apellido2=$_POST['apellido2'];
        $numTel=$_POST['numTel'];
        $boleta=$_POST['boleta'];
        $correo=$_POST['correo'];
        $estatura=$_POST['estatura'];
        $usuario=$_POST['usuario'];
        $pwd=password_hash($_POST['pwd'], PASSWORD_BCRYPT);
        $carpetaDestino="archivos/";
        $rutaCredencial="";
        $rutaHorario="";

        if(!is_dir($carpetaDestino) && !mkdir($carpetaDestino, 0755, true))
            die("<br><strong class='errorPHP'>Error al crear la carpeta de destino.</strong>");

        if(isset($_FILES['credencial']) && $_FILES['credencial']['error']===UPLOAD_ERR_OK){
                $credencialNombreTmp=$_FILES['credencial']['tmp_name'];
                $nombreCredencial=$boleta . "-credencial.pdf";
                $rutaCredencial=$carpetaDestino . $nombreCredencial;
                if(!move_uploaded_file($credencialNombreTmp, $rutaCredencial))
                    throw new Exception("Error al mover el archivo de credencial.");
        }
        else
            throw new Exception("No se ha recibido el archivo de credencial.");


        if(isset($_FILES['horario']) && $_FILES['horario']['error']===UPLOAD_ERR_OK){
            $horarioNombreTmp=$_FILES['horario']['tmp_name'];
            $nombreHorario=$boleta . "-horario.pdf";
            $rutaHorario=$carpetaDestino . $nombreHorario;
            if(!move_uploaded_file($horarioNombreTmp, $rutaHorario))
                throw new Exception("Error al mover el archivo de horario.");

        }
        else
            throw new Exception("Error en el archivo de horario.");

        $consulta="SELECT*FROM alumno WHERE correo='$correo'";
        $resultado=mysqli_query($conexion, $consulta);
        if(mysqli_num_rows($resultado)>0)
            throw new Exception("El correo ingresado ya está registrado.");

        $consulta="SELECT*FROM alumno WHERE usuario='$usuario'";
        $resultado=mysqli_query($conexion, $consulta);
        if(mysqli_num_rows($resultado)>0)
            throw new Exception("El usuario ingresado ya está registrado.");

        $insercion="INSERT INTO alumno(boleta, tipoTramite, nombre, apellido1, apellido2, numTel, correo, estatura, usuario, pwd, rutaCredencial, rutaHorario) VALUES ('$boleta', '$tipoTramite', '$nombre', '$apellido1', '$apellido2', '$numTel', '$correo', '$estatura', '$usuario', '$pwd', '$rutaCredencial', '$rutaHorario')";
        if(!mysqli_query($conexion, $insercion))
            throw new Exception("Error al insertar datos del alumno: " . mysqli_error($conexion));

        $consultaDisponibilidad="SELECT COUNT(*) AS total FROM solicitud";
        $resultado=mysqli_query($conexion, $consultaDisponibilidad);
        if(!$resultado)
                throw new Exception("Error al consultar la disponibilidad: " . mysqli_error($conexion));

        $cantidadDisponibles=mysqli_fetch_array($resultado);
        $total=$cantidadDisponibles['total'];
        $estatusSolicitud=($total>=10) ? 'Lista de espera' : 'Pendiente';

        if($total>=10){
            $insercionSolicitud="INSERT INTO solicitud (alumno, tipoTramite, locker, estatus) VALUES ('$boleta', '$tipoTramite', NULL, '$estatusSolicitud')";
            if(!mysqli_query($conexion, $insercionSolicitud))
                throw new Exception("Error al insertar la solicitud: " . mysqli_error($conexion));
        }
        else{
            if($tipoTramite=='renovacion'){
                $noLocker=$_POST['noLocker'];
                $consulta="SELECT*FROM alumno WHERE numLocker='$noLocker'";
                $resultado=mysqli_query($conexion, $consulta);
                if(mysqli_num_rows($resultado)>0)
                    throw new Exception("El número de casillero ya está asignado a otro alumno.");

                $actualizarAlumno="UPDATE alumno SET numLocker='$noLocker' WHERE boleta='$boleta'";
                $actualizarLocker="UPDATE casillero SET estatus='No disponible' WHERE numLocker='$noLocker'";
            
                if(!mysqli_query($conexion, $actualizarAlumno) || !mysqli_query($conexion, $actualizarLocker))
                    throw new Exception("Error al actualizar el casillero.");
            }
            $locker=($tipoTramite=='renovacion')?$noLocker:NULL;
            $insercionSolicitud="INSERT INTO solicitud (alumno, tipoTramite, locker, estatus) VALUES ('$boleta', '$tipoTramite', ".($locker===NULL?"NULL":$locker).", '$estatusSolicitud')";
            if(!mysqli_query($conexion, $insercionSolicitud))
                throw new Exception("Error al insertar la solicitud: " . mysqli_error($conexion));
        }

        mysqli_commit($conexion);
        header("Location: inicioAdmin.php");
        exit();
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