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

    if($_SERVER['REQUEST_METHOD']==='POST'){
        $boleta=$_POST['boletaEliminar'];
        mysqli_begin_transaction($conexion);
        try{
            $consultaAlumno="SELECT rutaCredencial, rutaHorario, rutaComprobantePago FROM alumno WHERE boleta='$boleta'";
            $resultadoAlumno=mysqli_query($conexion, $consultaAlumno);
            if(!$resultadoAlumno)
                throw new Exception("Error al consultar las rutas de los PDF del alumno: " . mysqli_error($conexion));

            if(mysqli_num_rows($resultadoAlumno)>0){
                $alumno=mysqli_fetch_array($resultadoAlumno);
                $rutaCredencial=$alumno['rutaCredencial'];
                $rutaHorario=$alumno['rutaHorario'];
                $rutaComprobantePago=$alumno['rutaComprobantePago'];
            }
            else{
                throw new Exception("Alumno no registrado: " . mysqli_error($conexion));
            }

            if(file_exists($rutaCredencial))
                unlink($rutaCredencial);

            if(file_exists($rutaHorario))
                unlink($rutaHorario);
            
            if(file_exists($rutaComprobantePago))
                unlink($rutaComprobantePago);
            
            $consularLocker="SELECT numLocker FROM alumno WHERE boleta='$boleta'";
            $resultado=mysqli_query($conexion, $consularLocker);
            if(!$resultado)
                throw new Exception("Error al consultar el locker del alumno: " . mysqli_error($conexion));

            if(mysqli_num_rows($resultado)>0){
                $lockerAlumno=mysqli_fetch_array($resultado);
                $numLocker=$lockerAlumno['numLocker'];
            }
            else
                throw new Exception("No se encontró un alumno con la boleta: $boleta");

            $actualizarLocker="UPDATE casillero SET estatus='Disponible' WHERE numLocker='$numLocker'";
            if(!mysqli_query($conexion, $actualizarLocker))
                throw new Exception("Error al actualizar el locker: " . mysqli_error($conexion));
            
            $eliminarSolicitud="DELETE FROM solicitud WHERE alumno='$boleta'";
            if(!mysqli_query($conexion, $eliminarSolicitud))
                throw new Exception("Error al eliminar la solicitud del alumno: " . mysqli_error($conexion));

            $EliminarAlumno="DELETE FROM alumno WHERE boleta='$boleta'";
            if(!mysqli_query($conexion, $EliminarAlumno))
                throw new Exception("Error al eliminar el alumno: " . mysqli_error($conexion));

            $resetearId="SET @indice=0";
            if(!mysqli_query($conexion, $resetearId))
                throw new Exception("Error al resetar el conteo de ID'S de solicitud: " . mysqli_error($conexion));
            
            $actualizarIDs="UPDATE solicitud SET numSolicitud=(@indice := @indice+1)";
            if(!mysqli_query($conexion, $actualizarIDs))
                throw new Exception("Error al resetar ID'S de solicitud: " . mysqli_error($conexion));
            
            mysqli_commit($conexion);
            header("Location: listadoLockers.php");
            exit();
        }catch(Exception $e){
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
        }finally{
            mysqli_close($conexion);
        }
    }
?>