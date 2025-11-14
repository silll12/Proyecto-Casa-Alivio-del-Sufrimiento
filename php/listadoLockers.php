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

    $consultaAlumnos="SELECT*FROM alumno ORDER BY fechaRegistro";
    $resultadoAlumnos=mysqli_query($conexion, $consultaAlumnos);
    $alumnos=[];
    while($alumno=mysqli_fetch_array($resultadoAlumnos))
        $alumnos[]=$alumno;

    $consultaLockers="SELECT numLocker, estatus FROM casillero WHERE estatus='Disponible'";
    $resultadoLockers=mysqli_query($conexion, $consultaLockers);
    $lockers=[];
    while($locker=mysqli_fetch_array($resultadoLockers))
        $lockers[]=$locker;

    $consultaListaEsp="SELECT alumno, estatus FROM solicitud WHERE estatus='Lista de espera'";
    $resultadoListaEsp=mysqli_query($conexion, $consultaListaEsp);
    $listaEsp=[];
    while($le=mysqli_fetch_array($resultadoListaEsp))
        $listaEsp[]=$le['alumno'];

    $alumnosListaEsp=[];
    $alumnosRestantes=[];
    foreach($alumnos as $alumno){
        if(in_array($alumno['boleta'], $listaEsp))
            $alumnosListaEsp[]=$alumno;
        else
            $alumnosRestantes[]=$alumno;
    }
    $alumnosMenos160=[];
    $alumnosMas161=[];
    foreach($alumnosRestantes as $alumno){
        if($alumno['estatura']<=160)
            $alumnosMenos160[]=$alumno;
        else
            $alumnosMas161[]=$alumno;
    }
    usort($alumnosMenos160, function($a, $b){
        return $a['estatura']-$b['estatura'];
    });
    usort($alumnosMas161, function($a, $b){
        return $a['estatura']-$b['estatura'];
    });
    usort($alumnosListaEsp, function($a, $b){
        return strtotime($a['fechaRegistro'])-strtotime($b['fechaRegistro']);
    });
    $alumnosRestantesOrdenados=array_merge($alumnosMenos160, $alumnosMas161);
    $alumnosOrdenados=array_merge($alumnosRestantesOrdenados, $alumnosListaEsp);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Asignación de lockers</title>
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
            <h3>Bienvenid@, <?php echo $_SESSION['usuario'];?></h3>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="inicioAdmin.php" class="nav-link">Inicio</a>
                    </li>
                    <li class="nav-item">
                        <a href="listadoLockers.php" class="nav-link">Asignar lockers</a>
                    </li>
                    <li class="nav-item">
                        <a href="registrarAlumnoAdmin.php" class="nav-link">Registrar un alumno</a>
                    </li>
                    <li class="nav-item">
                        <a href="cerrarSesion.php" class="nav-link">Cerrar sesión</a>
                    </li>
                </ul>
            </div>
            <a class="navbar-brand" href="https://www.escom.ipn.mx/" target="_blank">
                <img src="../imgs/escudoESCOM.png" alt="Escuela Superior de Cómputo" title="Escuela Superior de Cómputo" style="height: 45px;">
            </a>
        </div>
    </nav>
    <div class="container mt-5">
        <h3>Asignación de lockers</h3>
        <table class="table">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">Boleta</th>
                    <th scope="col">Estatura</th>
                    <th scope="col">Nombre del alumno</th>
                    <th scope="col">Locker</th>
                    <th scope="col">Acción</th>
                </tr>
            </thead>
            <tbody>
            <?php
                foreach($alumnosOrdenados as $alumno){
                    $boleta=$alumno['boleta'];
                    $estatura=$alumno['estatura'];
                    $nombreCompleto=$alumno['nombre'].' '.$alumno['apellido1'].' '.$alumno['apellido2'];
                    $numLockerAsignado=$alumno['numLocker'];
                    $consultaSolicitud="SELECT*FROM solicitud WHERE alumno='$boleta' AND estatus='Pendiente'";
                    $resultadoSolicitud=mysqli_query($conexion, $consultaSolicitud);
                    if(!$resultadoSolicitud)
                        die('Error en la consulta SQL de solicitud pendiente: '.mysqli_error($conexion));
                
                    $isSolicitudPendiente=mysqli_num_rows($resultadoSolicitud)>0;
            ?>
                <tr>
                    <td><?php echo $boleta; ?></td>
                    <td><?php echo $estatura; ?></td>
                    <td><?php echo $nombreCompleto; ?></td>
                    <td>
                        <form name="asignacion" method="post" action="asignarLocker.php">
                            <?php if($isSolicitudPendiente){
                                if($numLockerAsignado){ ?>
                                    <strong style="color:#121956"><?php echo $numLockerAsignado; ?></strong>
                                <?php }else{ ?>
                                    <select class="form-select" name="numLocker">
                                        <option value="">Selecciona un locker</option>
                                        <?php
                                            foreach($lockers as $locker){
                                                $numLocker=$locker['numLocker'];
                                                echo "<option value='{$numLocker}'>{$numLocker}</option>";
                                            }
                                        ?>
                                    </select>
                                    <input type="hidden" name="boleta" value="<?php echo $boleta; ?>">
                                <?php }
                            }elseif($numLockerAsignado){ ?>
                                <strong style="color:#121956"><?php echo $numLockerAsignado; ?></strong>
                            <?php }else{ ?>
                                <strong style="color:#121956">En lista de espera</strong>
                            <?php } ?>
                    </td>
                    <td>
                        <button type="submit" class="btn btn-primary" <?php echo !$isSolicitudPendiente ? 'disabled' : ''; ?>>Asignar Locker</button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop" data-boleta="<?php echo $boleta; ?>" data-nombre="<?php echo $alumno['nombre']; ?>" data-apellido1="<?php echo $alumno['apellido1']; ?>" data-apellido2="<?php echo $alumno['apellido2']; ?>" data-numTel="<?php echo $alumno['numTel']; ?>" data-correo="<?php echo $alumno['correo']; ?>" data-estatura="<?php echo $alumno['estatura']; ?>" data-usuario="<?php echo $alumno['usuario']; ?>" onclick="mostrarModalEditarAlumno(this)">Editar</button>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modal-eliminar" data-boleta="<?php echo $boleta; ?>" data-nombre="<?php echo $nombreCompleto; ?>"onclick="eliminarAlumnoConfirmar(this);">Eliminar</button>
                    </td>
                    </form>
                </tr>
            <?php } ?>
        </tbody>
    </table>
    </div>
    <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="editarAlumnoModalLabel">Editar Alumno</h5>
                </div>
                <div class="modal-body">
                    <form id="formEditarAlumno" name="formEditarAlumno" method="post" action="editarAlumno.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="boleta" class="form-label">Boleta</label>
                            <input type="text" class="form-control" id="boleta" name="boleta" readonly>
                        </div>
                        <div class="mb-3">
                            <label for="nombre" class="form-label">Nombre</label>
                            <input type="text" class="form-control" id="nombre" name="nombre" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido1" class="form-label">Primer Apellido</label>
                            <input type="text" class="form-control" id="apellido1" name="apellido1" required>
                        </div>
                        <div class="mb-3">
                            <label for="apellido2" class="form-label">Segundo Apellido</label>
                            <input type="text" class="form-control" id="apellido2" name="apellido2" required>
                        </div>
                        <div class="mb-3">
                            <label for="numTel" class="form-label">Número telefónico</label>
                            <input type="text" class="form-control" id="numTel" name="numTel" required>
                        </div>
                        <div class="mb-3">
                            <label for="correo" class="form-label">Correo electrónico</label>
                            <input type="email" class="form-control" id="correo" name="correo" required>
                        </div>
                        <div class="mb-3">
                            <label for="estatura" class="form-label">Estatura</label>
                            <input type="number" class="form-control" id="estatura" name="estatura">
                        </div>
                        <div class="mb-3">
                            <label for="credencial" class="form-label">Credencial del IPN vigente (subir un archivo PDF)</label>
                            <input type="file" class="form-control w-75 mb-3" id="credencial" accept=".pdf" name="credencial">
                        </div>
                        <div class="mb-3">
                            <label for="horario" class="form-label">Horario de clases (subir un archivo PDF)</label>
                            <input type="file" class="form-control w-75 mb-3" id="horario" accept=".pdf" name="horario">
                        </div>
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Usuario</label>
                            <input type="text" class="form-control" id="usuario" name="usuario" required>
                        </div>
                        <button type="submit" class="btn btn-primary" onclick="validarEditarAlumno(event);">Guardar Cambios</button>
                        <button type="button" class="btn btn-primary" data-bs-dismiss="modal" onclick="eliminarErrores();">Salir</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal-eliminar" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalLabel">Confirmación</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <h4>¿Desea eliminar al alumno seleccionado?</h4><br>
                        <div style="text-align: center; font-weight: bold; color: #121956;">
                            <p>Nombre: <span id="nombreAlumno"></span></p>
                            <p>Boleta: <span id="boletaAlumno"></span></p>
                        </div>
                    </div>
                    <form id="formEliminarAlumno" method="post" action="eliminarAlumno.php">
                        <input type="hidden" id="boletaEliminar" name="boletaEliminar">
                        <button type="submit" class="btn btn-primary">Eliminar alumno</button>
                    </form>
                </div>
            </div>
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
    <script>
        document.addEventListener('DOMContentLoaded', function(){
            const selects=document.querySelectorAll('select[name="numLocker"]');
            const botones=document.querySelectorAll('button[type="submit"]');
            botones.forEach(function(boton){
                boton.disabled=true;
            });
            selects.forEach(function(select){
                select.addEventListener('change', function(){
                    const row=select.closest('tr');
                    const botonActivo=row.querySelector('button[type="submit"]');
                    botones.forEach(function(boton){
                        boton.disabled=true;
                    });
                    if(select.value){
                        botonActivo.disabled=false;
                    }
                });
            });
        });
        const mostrarError=(input, mensaje)=>{
            input.classList.add("errorInput");
            let errorMensaje=input.nextElementSibling;
            if(!errorMensaje || !errorMensaje.classList.contains("errorMensaje")) {
                errorMensaje=document.createElement("div");
                errorMensaje.classList.add("errorMensaje");
                input.parentNode.appendChild(errorMensaje);
            }
            errorMensaje.innerHTML=mensaje;
        };
        const limpiarError=(input)=>{
            input.classList.remove("errorInput");
            const errorMensaje=input.nextElementSibling;
            if(errorMensaje && errorMensaje.classList.contains("errorMensaje"))
                errorMensaje.remove();
        };
        //Funciones de validación de cada dato con expresiones regulares
        const validarNombre=(nombre)=>{
            const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
            return validez.test(nombre);
        }
        const validarApellido1=(apellido1)=>{
            const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
            return validez.test(apellido1);
        }
        const validarApellido2=(apellido2)=>{
            const validez=/^[A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+( [A-ZÁÉÍÓÚÜÑa-záéíóúüñ]+)*$/;
            return validez.test(apellido2);
        }
        const validarNumTel=(numTel)=>{
            const validez=/^\d{10}$/;
            return validez.test(numTel);
        }
        const validarCorreo=(correo)=>{
            const validez=/^[a-z]+[0-9]{4}@alumno\.ipn\.mx$/;
            return validez.test(correo);
        }
        const validarEstatura=(estatura)=>{
            const validez=/^\d{3}$/;
            return validez.test(estatura);
        }
        const validarNoLocker=(noLocker)=>{
            const validez=/^(100|[1-9][0-9]?)$/;
            return validez.test(noLocker);
        }
        const validarUsuario=(usuario)=>{
            const validez=/([A-Za-z].*?){5,}/;
            return validez.test(usuario);
        }
        function mostrarModalEditarAlumno(boton){
            const botones=document.querySelectorAll('.modal button[type="submit"]');
            botones.forEach(function(boton){
                boton.disabled=false;
            });
            const boleta=boton.getAttribute('data-boleta');
            const nombre=boton.getAttribute('data-nombre');
            const apellido1=boton.getAttribute('data-apellido1');
            const apellido2=boton.getAttribute('data-apellido2');
            const numTel=boton.getAttribute('data-numTel');
            const correo=boton.getAttribute('data-correo');
            const estatura=boton.getAttribute('data-estatura');
            const usuario=boton.getAttribute('data-usuario');
            document.getElementById('boleta').value=boleta;
            document.getElementById('nombre').value=nombre;
            document.getElementById('apellido1').value=apellido1;
            document.getElementById('apellido2').value=apellido2;
            document.getElementById('numTel').value=numTel;
            document.getElementById('correo').value=correo;
            document.getElementById('estatura').value=estatura;
            document.getElementById('usuario').value=usuario;
        }
        function validarEditarAlumno(event){
            const nombre=document.getElementById('nombre');
            const apellido1=document.getElementById('apellido1');
            const apellido2=document.getElementById('apellido2');
            const numTel=document.getElementById('numTel');
            const correo=document.getElementById('correo');
            const boleta=document.getElementById('boleta');
            const estatura=document.getElementById('estatura');
            let validez=true;
            event.preventDefault();
            if(!validarNombre(nombre.value.trim())){
                mostrarError(nombre,"Nombre ingresado no válido.");
                validez=false;
            }
            else
                limpiarError(nombre);
        
            if(!validarApellido1(apellido1.value.trim())){
                mostrarError(apellido1, "Apellido ingresado no válido.");
                validez=false;
            }
            else
                limpiarError(apellido1);
        
            if(apellido2.value.trim() && !validarApellido2(apellido2.value.trim())){
                mostrarError(apellido2, "Apellido no válido.");
                validez=false;
            }
            else
                limpiarError(apellido2);
        
            if(!validarNumTel(numTel.value.trim())){
                mostrarError(numTel, "Número telefónico no válido.");
                validez=false;
            }
            else
                limpiarError(numTel);
        
            if(!validarCorreo(correo.value.trim())){
                mostrarError(correo, "Correo electrónico no válido.");
                validez=false;
            }
            else
                limpiarError(correo);
        
            if(!validarEstatura(estatura.value.trim())){
                mostrarError(estatura, "Valor ingresado no válido.");
                validez=false;
            }
            else
                limpiarError(estatura);
        
            if(!validarUsuario(usuario.value.trim())){
                mostrarError(usuario, "El nombre de usuario debe contener al menos 5 letras.");
                validez=false;
            }
            else
                limpiarError(usuario);
        
            if(validez)
                document.formEditarAlumno.submit();
        }
        function eliminarErrores(){
            const campos=document.querySelectorAll('#formEditarAlumno .form-control');
            campos.forEach(campo => {
                limpiarError(campo);
            });
        }
        function eliminarAlumnoConfirmar(boton){
            const botones=document.querySelectorAll('.modal button[type="submit"]');
            botones.forEach(function(boton){
                boton.disabled=false;
            });
            const boleta=boton.getAttribute('data-boleta');
            const nombre=boton.getAttribute('data-nombre');
            document.getElementById('boletaAlumno').textContent=boleta;
            document.getElementById('nombreAlumno').textContent=nombre;
            document.getElementById('boletaEliminar').value=boleta;
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="../js/jquery-3.7.1.min.js"></script>
</body>
</html>