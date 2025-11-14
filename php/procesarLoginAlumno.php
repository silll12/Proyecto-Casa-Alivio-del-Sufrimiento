<?php
    session_start();
    date_default_timezone_set('America/Mexico_City');
    $conexion=mysqli_connect("localhost", "root", "", "lockscom");
    mysqli_set_charset($conexion, "utf8");

    if($conexion->connect_error)
        die("Error en la conexión: " . $conexion->connect_error);

    echo "<link rel='stylesheet' href='../css/estilos.css?v=1.0'>";
    mysqli_begin_transaction($conexion);
    try{
        $usuario=$_POST['usuario'];
        $pwd=$_POST['pwd'];

        $consulta="SELECT*FROM alumno WHERE usuario='$usuario'";
        $resultado=mysqli_query($conexion, $consulta);
        if(mysqli_num_rows($resultado)==1){
            $alumno=mysqli_fetch_array($resultado);
            $pwdCifrada=$alumno['pwd'];
            if(password_verify($pwd, $pwdCifrada)){
                $_SESSION['boleta']=$alumno['boleta'];
                $_SESSION['nombre']=$alumno['nombre'];
                $_SESSION['tipoTramite']=$alumno['tipoTramite'];
                $_SESSION['numLocker']=$alumno['numLocker'];
                $_SESSION['apellido1']=$alumno['apellido1'];
                $_SESSION['apellido2']=$alumno['apellido2'];
                $_SESSION['correo']=$alumno['correo'];
                $_SESSION['numTel']=$alumno['numTel'];
                $noLocker=$alumno['numLocker'];
                $rutaComprobantePago=$alumno['rutaComprobantePago'];
                $boleta=$alumno['boleta'];
                $tipoTramite=$alumno['tipoTramite'];
                $fechaRegistro=strtotime(trim($alumno['fechaRegistro']));
                $fechaActual=time();
                $tiempoTranscurrido=round(($fechaActual-$fechaRegistro)/60);

                $consultaEstatus="SELECT estatus FROM solicitud WHERE alumno='$boleta'";
                $resultadoEstatus=mysqli_query($conexion, $consultaEstatus);
                if(!$resultadoEstatus)
                    throw new Exception("Error al consultar el estatus de la solicitud: ".mysqli_error($conexion));

                $estatus=mysqli_fetch_array($resultadoEstatus)['estatus'];
                if($tipoTramite=='primeraVez'){
                    if($tiempoTranscurrido<2){
                        header("Location: acuerdoUsoLockerEspera.php");
                        exit();
                    }
                    if($tiempoTranscurrido>=2){
                        if($estatus=='Lista de espera'){
                            header("Location: anuncioListaEspera.php");
                            exit();
                        }
                        else{
                            //Periodo que tengo para subir el pago (2 minutos)
                            if($tiempoTranscurrido<=4){
                                if($noLocker==NULL){
                                    header("Location: anuncioEsperaAsignacion.php");
                                    exit();
                                }
                                if($noLocker!=NULL && empty($rutaComprobantePago)){
                                    header("Location: acuerdoUsoLocker.php");
                                    exit();
                                }
                                if(!empty($rutaComprobantePago) && $noLocker!=NULL){
                                    header("Location: acuerdoUsoLockerGenerarAcuse.php");
                                    exit();
                                }
                            }
                            //Escenarios en los que se manda a lista de espera en primeraVez
                            elseif($tiempoTranscurrido>4){
                                //Si no se me asignó locker
                                if(($noLocker==NULL && $estatus==='Pendiente')){
                                    $actualizacion="UPDATE solicitud SET estatus='Lista de espera', locker=NULL WHERE alumno='$boleta'";
                                    if(!mysqli_query($conexion, $actualizacion))
                                        throw new Exception("Error al actualizar la solicitud: " . mysqli_error($conexion));
                                    mysqli_commit($conexion);
                                    header("Location: anuncioListaEspera.php");
                                    exit();
                                }
                                //Si se me asignó locker pero no subí mi pago a tiempo
                                if($noLocker!=NULL && empty($rutaComprobantePago)){
                                    $actualizacion="UPDATE solicitud SET estatus='Lista de espera', locker=NULL WHERE alumno='$boleta'";
                                    if(!mysqli_query($conexion, $actualizacion))
                                        throw new Exception("Error al actualizar la solicitud: " . mysqli_error($conexion));

                                    $actualizacion="UPDATE casillero SET estatus='Disponible' WHERE numLocker='$noLocker'";
                                    if(!mysqli_query($conexion, $actualizacion))
                                        throw new Exception("Error al actualizar la solicitud: " . mysqli_error($conexion));

                                    $actualizacion="UPDATE alumno SET numLocker=NULL WHERE numLocker='$noLocker'";
                                    if(!mysqli_query($conexion, $actualizacion))
                                        throw new Exception("Error al actualizar la solicitud: " . mysqli_error($conexion));

                                    mysqli_commit($conexion);
                                    header("Location: anuncioListaEspera.php");  
                                    exit();
                                }
                                //Si ya subí mi pago y quiero generar mi acuse
                                if(!empty($rutaComprobantePago) && $noLocker!=NULL){
                                    header("Location: acuerdoUsoLockerGenerarAcuse.php");
                                    exit();
                                }
                            }
                        }
                        exit();
                    }
                    exit();
                }
                elseif($tipoTramite=='renovacion'){
                    //Tengo dos minutos para subir el pago
                    if($tiempoTranscurrido<2){
                        if(!empty($rutaComprobantePago))
                            header("Location: acuerdoUsoLockerGenerarAcuse.php");
                        else
                            header("Location: subirPagoRenovacion.php");
                        exit();
                    }
                    //Si no supo el pago en el tiempo indicado, voy a lista de espera
                    elseif($tiempoTranscurrido>=2){
                        //Si ya subí mi pago y quiero generar mi acuse (Al acceder por segunda vez)
                        if(!empty($rutaComprobantePago))
                            header("Location: acuerdoUsoLockerGenerarAcuse.php");
                    
                        elseif($noLocker!=NULL && empty($rutaComprobantePago)){
                            $actualizacion="UPDATE casillero SET estatus='Disponible' WHERE numLocker='$noLocker'";
                            if(!mysqli_query($conexion, $actualizacion))
                                throw new Exception("Error al actualizar el casillero: ".mysqli_error($conexion));
                            //Actualizar los registros dependientes dependientes
                            $consultaSolicitud="SELECT*FROM solicitud WHERE alumno='$boleta' AND locker='$noLocker'";
                            $resultadoSolicitud=mysqli_query($conexion, $consultaSolicitud);
                            if(mysqli_num_rows($resultadoSolicitud)>0){
                                $actualizarRegistrosSolicitud="UPDATE solicitud SET locker=NULL WHERE alumno='$boleta' AND locker='$noLocker'";
                                if(!mysqli_query($conexion, $actualizarRegistrosSolicitud))
                                    throw new Exception("Error al actualizar los registros dependientes en solicitud: " . mysqli_error($conexion));
                            }
                            $actualizacion="UPDATE alumno SET numLocker=NULL WHERE boleta='$boleta'";
                            if(!mysqli_query($conexion, $actualizacion))
                                throw new Exception("Error al actualizar el casillero del alumno: " . mysqli_error($conexion));
                            
                            $actualizacion="UPDATE solicitud SET estatus='Lista de espera', locker=NULL WHERE alumno='$boleta'";
                            if(!mysqli_query($conexion, $actualizacion))
                                throw new Exception("Error al actualizar la solicitud: " . mysqli_error($conexion));
                            
                            mysqli_commit($conexion);
                            header("Location: anuncioListaEspera.php");
                            exit();
                        }
                        elseif($estatus=='Lista de espera'){
                            header("Location: anuncioListaEspera.php");
                            exit();
                        }
                    }
                    exit();
                }
                exit();
            }
            else
                throw new Exception("Usuario o contraseña incorectos");
        }
        else
            throw new Exception("Usuario o contraseña incorectos");
    }catch(Exception $e){
        mysqli_rollback($conexion);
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
        if(isset($resultado))
            mysqli_free_result($resultado);
        mysqli_close($conexion);
    }
?>