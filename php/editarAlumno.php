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
        $boleta=$_POST['boleta'];
        $nombre=$_POST['nombre'];
        $apellido1=$_POST['apellido1'];
        $apellido2=$_POST['apellido2'];
        $numTel=$_POST['numTel'];
        $correo=$_POST['correo'];
        $estatura=$_POST['estatura'];
        $usuario=$_POST['usuario'];
        $carpetaDestino="archivos/";
        $rutaCredencial="";
        $rutaHorario="";
        mysqli_begin_transaction($conexion);
        try{
            $consulaRutasPDF="SELECT rutaCredencial, rutaHorario FROM alumno WHERE boleta='$boleta'";
            $resultadoRutas=mysqli_query($conexion,$consulaRutasPDF);
            if(!$resultadoRutas)
                throw new Exception("Error al consultar las rutas de los archivos: " . mysqli_error($conexion));

            if(mysqli_num_rows($resultadoRutas)>0){
                $rutas=mysqli_fetch_array($resultadoRutas);
                $rutaCredencial=$rutas['rutaCredencial'];
                $rutaHorario=$rutas['rutaHorario'];
            }
            else
                throw new Exception("Rutas no encontradas". mysqli_error($conexion));

            $consultarUsuario="SELECT usuario, boleta FROM alumno WHERE usuario='$usuario'";
            $resultadoUsuario=mysqli_query($conexion, $consultarUsuario);
            if(mysqli_num_rows($resultadoUsuario)>0){
                $usuarioExistente=mysqli_fetch_array($resultadoUsuario);
                if($usuarioExistente['boleta']!==$boleta)
                    throw new Exception("El usuario ingresado ya está registrado.");
            }
            
            $actualizacion="UPDATE alumno SET nombre='$nombre', apellido1='$apellido1', apellido2='$apellido2', numTel='$numTel', correo='$correo', estatura='$estatura', usuario='$usuario' WHERE boleta='$boleta'";
            if(!mysqli_query($conexion, $actualizacion))
                throw new Exception("Error al modificar los datos del alumno: " . mysqli_error($conexion));

            if(isset($_FILES['credencial']) && $_FILES['credencial']['error']===UPLOAD_ERR_OK){
                $credencialNombreTmp=$_FILES['credencial']['tmp_name'];
                $nombreCredencial=$boleta."-credencial.pdf";
                $rutaCredencial=$carpetaDestino . $nombreCredencial;
                if(file_exists($rutaCredencial))
                    unlink($rutaCredencial);

                if(!move_uploaded_file($credencialNombreTmp, $rutaCredencial))
                    throw new Exception("Error al mover el archivo de credencial.");
            }

            if(isset($_FILES['horario']) && $_FILES['horario']['error']===UPLOAD_ERR_OK){
                $horarioNombreTmp=$_FILES['horario']['tmp_name'];
                $nombreHorario=$boleta."-horario.pdf";
                $rutaHorario=$carpetaDestino . $nombreHorario;
                if(file_exists($rutaHorario))
                    unlink($rutaHorario);
                
                if(!move_uploaded_file($horarioNombreTmp, $rutaHorario))
                    throw new Exception("Error al mover el archivo de horario.");
            }

            if($rutaCredencial!=""){
                $actualizarRutaCredencial="UPDATE alumno SET rutaCredencial='$rutaCredencial' WHERE boleta='$boleta'";
                if(!mysqli_query($conexion, $actualizarRutaCredencial))
                    throw new Exception("Error al actualizar la ruta de la credencial" . mysqli_error($conexion));
            }

            if($rutaHorario!=""){
                $actualizarRutaHorario="UPDATE alumno SET rutaHorario='$rutaHorario' WHERE boleta='$boleta'";
                if(!mysqli_query($conexion, $actualizarRutaHorario))
                    throw new Exception("Error al actualizar la ruta del horario" . mysqli_error($conexion));
            }
    
            mysqli_commit($conexion);
            header("Location: listadoLockers.php");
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
    }
?>