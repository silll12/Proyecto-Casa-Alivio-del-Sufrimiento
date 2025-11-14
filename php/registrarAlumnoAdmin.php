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
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de alumnos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css?v=1.2">
    <link rel="icon" href="../imgs/icono.ico">
</head>
<body>
    <!-- NAVBAR -->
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
    <div id="tituloFormulario">
        <div id="instrucciones">
            <h5>El uso de los datos está protegido. Para dar de alta a un alumno(a), considere las siguientes instrucciones.</h5>
            <ul>
                <li>Proporcione al alumno(a) su usuario y contraseña, pues estos datos son necesarios para que pueda consultar el archivo del acuse de su locker (en caso de que se le sea asignado).</li>
                <li>El correo debe ser institucional, no se aceptará otro correo electrónico.</li>
                <li><strong>Verifique que antes de enviar la solicitud, todos los datos sean correctos.</strong></li>
            </ul>
        </div>
    </div>
    <div id="contenidoFormulario">
        <section class="container">
        <form name="solicitud" method="post" onsubmit="validarSolcitud(event)" action="procesarRegistroAdmin.php" enctype="multipart/form-data" id="formSolicitud">
            <button class="btn btn-primary" type="button" id="volverInicio">Volver al inicio</button><br><br>
            <div id="tramite">
                <label>Seleccione el tipo de trámite:</label><br><br>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipoTramite" id="renovacion" value="renovacion">
                    <label class="form-check-label" for="renovacion">Renovación</label>
                </div>
                <div class="form-check form-check-inline">
                    <input class="form-check-input" type="radio" name="tipoTramite" id="primeraVez" value="primeraVez">
                    <label class="form-check-label" for="primeraVez">Solicitud por primera vez</label>
                </div>
            </div>
            <br>
            <div class="mb-3" id="locker">
                <label for="noLocker" class="form-label" id="textonoLocker">Número de locker (asignado el semestre anterior)</label>
                <input type="text" class="form-control w-25 mb-1" id="noLocker" name="noLocker" required>
            </div>
            <div class="mb-3">
              <label for="nombre" class="form-label">Nombre(s)</label>
              <input type="text" class="form-control w-50 mb-2" id="nombre" name="nombre" required>
            </div>
            <div class="mb-3">
                <label for="apellido1" class="form-label">Primer apellido</label>
                <input type="text" class="form-control w-50 mb-2" id="apellido1" name="apellido1" required>
            </div>
            <div class="mb-3">
                <label for="apellido2" class="form-label">Segundo apellido</label>
                <input type="text" class="form-control w-50 mb-2" id="apellido2" name="apellido2">
            </div>
        <div class="column">
            <div class="mb-3">
                <label for="numTel" class="form-label">Número telefónico</label>
                <input type="tel" class="form-control w-50 mb-2" id="numTel" placeholder="Teléfono fijo o celular" name="numTel" required>
            </div>
            <div class="mb-3">
                <label for="boleta" class="form-label">Número de boleta</label>
                <input type="text" class="form-control w-50 mb-2" id="boleta" name="boleta" required>
            </div>
        </div>
            <div class="mb-3">
                <label for="correo" class="form-label">Correo electrónico institucional</label>
                <input type="email" class="form-control w-75 mb-3" id="correo" placeholder="nombrealumno@alumno.ipn.mx" name="correo" required>
            </div>
            <div class="mb-3">
                <label for="estatura" class="form-label">¿Cuál es tu estatura?</label>
                <input type="number" class="form-control w-50 mb-2" id="estatura" step="1" min="130" max="210"placeholder="Estatura en cm" name="estatura" required>
            </div>
            <div class="mb-3">
                <label for="credencial" class="form-label">Credencial del IPN vigente (subir un archivo PDF)</label>
                <input type="file" class="form-control w-75 mb-3" id="credencial" accept=".pdf" name="credencial" required>
            </div>
            <div class="mb-3">
                <label for="horario" class="form-label">Horario de clases (subir un archivo PDF)</label>
                <input type="file" class="form-control w-75 mb-3" id="horario" accept=".pdf" name="horario" required>
            </div>
            <div class="mb-3">
                <label for="usuario" class="form-label">Usuario</label>
                <input type="text" class="form-control w-50 mb-2" id="usuario" name="usuario" required>
            </div>
            <div class="mb-3">
              <label for="pwd" class="form-label">Contraseña</label>
              <input type="password" class="form-control w-50 mb-2" id="pwd" name="pwd" required>
            </div>
            <button type="reset" class="btn btn-primary">Limpiar</button>
            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#staticBackdrop" onclick="validarSolcitud(event);">Validar solicitud</button>
            <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <h1 class="modal-title fs-5" id="staticBackdropLabel">Verifica que tus datos sean correctos</h1>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body" id="cuerpoModal"></div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Seguir editando</button>
                            <button type="submit" class="btn btn-primary" onclick="procesarFormulario(event);">Aceptar</button>
                            <div id="liveAlertPlaceholder"></div>
                        </div>
                    </div>
                </div>  
            </div>
        </form>
        <div class="modal fade" id="staticBackdrop" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-labelledby="staticBackdropLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body" id="cuerpoModalMensaje"></div>
                    <div class="modal-footer">
                        <div id="liveAlertPlaceholder"></div>
                    </div>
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
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script>
        //Ocultar el input del núm. de locker asignado antes si se solicita uno por primera vez
        $(document).ready(function(){
            $("div#locker").hide();
            $("input#renovacion").click(function(){
                $("div#locker").show();
            });
            $("input#primeraVez").click(function(){
                $("div#locker").hide();
            });
        });
        document.getElementById('volverInicio').addEventListener("click", function(event){
            event.preventDefault();
            window.location.href="inicioAdmin.php";
        });
        document.getElementById('formSolicitud').addEventListener('submit', function(event){
            event.preventDefault();
        });
        document.querySelectorAll('input').forEach(function(input){
            input.addEventListener('keydown', function(event){
                if(event.key==='Enter')
                    event.preventDefault();
            });
        });
        //Función para validar los datos del formulario de solicitud
        function validarSolcitud(event){
            const renovacion=document.getElementById('renovacion').checked;
            const primeraVez=document.getElementById('primeraVez').checked;
            const apartadoTramite=document.getElementById('tramite');
            const nombre=document.getElementById('nombre');
            const apellido1=document.getElementById('apellido1');
            const apellido2=document.getElementById('apellido2');
            const numTel=document.getElementById('numTel');
            const correo=document.getElementById('correo');
            const boleta=document.getElementById('boleta');
            const estatura=document.getElementById('estatura');
            const noLocker=document.getElementById('noLocker');
            const credencial=document.getElementById('credencial');
            const horario=document.getElementById('horario');
            const usuario=document.getElementById('usuario');
            const pwd=document.getElementById('pwd');
            let validez=true;
            if(!renovacion && !primeraVez){
                muestraErrorRadio(apartadoTramite, "Debe seleccionar un tipo de trámite.");
                validez=false;
            }
            else
                limpiarErrorRadio(apartadoTramite);
        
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
        
            if(!validarBoleta(boleta.value.trim())){
                mostrarError(boleta, "Número de boleta no válido.");
                validez=false;
            }
            else
                limpiarError(boleta);
        
            if(!validarEstatura(estatura.value.trim())){
                mostrarError(estatura, "Valor ingresado no válido.");
                validez=false;
            }
            else
                limpiarError(estatura);
        
            if(!validarPDF(credencial)){
                mostrarError(credencial, "Debes subir un archivo PDF.");
                validez=false;
            }
            else
                limpiarError(credencial);
        
            if(!validarPDF(horario)){
                mostrarError(horario, "Debes subir un archivo PDF.");
                validez=false;
            }
            else
                limpiarError(horario);
        
            if(!validarUsuario(usuario.value.trim())){
                mostrarError(usuario, "Su nombre de usuario debe contener al menos 5 letras.");
                validez=false;
            }
            else
                limpiarError(usuario);
            
            if(!validarPwd(pwd.value.trim())){
                mostrarError(pwd, "Su contraseña debe contener al menos 5 caracteres.");
                validez=false;
            }
            else
                limpiarError(pwd);

            if(renovacion){
                if(!validarNoLocker(noLocker.value.trim())){
                    mostrarError(noLocker, "Número de locker no válido.");
                    validez=false;
                }
                else
                    limpiarError(noLocker);
            }
            
            if(validez && primeraVez){
                let nombreCredencial=credencial.files[0].name;
                let nombreHorario=horario.files[0].name;
                const modalBody=document.getElementById("cuerpoModal");
                modalBody.innerHTML = `
                    <p><strong>Nombre:</strong> ${nombre.value}</p>
                    <p><strong>Apellido 1:</strong> ${apellido1.value}</p>
                    <p><strong>Apellido 2:</strong> ${apellido2.value}</p>
                    <p><strong>Teléfono:</strong> ${numTel.value}</p>
                    <p><strong>Correo:</strong> ${correo.value}</p>
                    <p><strong>Boleta:</strong> ${boleta.value}</p>
                    <p><strong>Estatura:</strong> ${estatura.value} cm</p>
                    <p><strong>PDF de credencial:</strong> ${nombreCredencial}</p>
                    <p><strong>PDF de horario:</strong> ${nombreHorario}</p>
                    <p><strong>Usuario:</strong> ${usuario.value}</p>
                    <p><strong>Contraseña:</strong> ${pwd.value}</p>
                `;
            }
            if(validez && renovacion){
                let nombreCredencial=credencial.files[0].name;
                let nombreHorario=horario.files[0].name;
                const modalBody=document.getElementById("cuerpoModal");
                modalBody.innerHTML = `
                    <p><strong>Nombre:</strong> ${nombre.value}</p>
                    <p><strong>Apellido 1:</strong> ${apellido1.value}</p>
                    <p><strong>Apellido 2:</strong> ${apellido2.value}</p>
                    <p><strong>Teléfono:</strong> ${numTel.value}</p>
                    <p><strong>Correo:</strong> ${correo.value}</p>
                    <p><strong>Boleta:</strong> ${boleta.value}</p>
                    <p><strong>Estatura:</strong> ${estatura.value} cm</p>
                    <p><strong>PDF de credencial:</strong> ${nombreCredencial}</p>
                    <p><strong>PDF de horario:</strong> ${nombreHorario}</p>
                    <p><strong>No. Locker (semestre anterior):</strong> ${noLocker.value}</p>
                    <p><strong>Usuario:</strong> ${usuario.value}</p>
                    <p><strong>Contraseña:</strong> ${pwd.value}</p>
                `;
            }
        }
        function muestraErrorRadio(contenedor, mensaje){
            let error=contenedor.querySelector('.textoErrorRadio');
            if (!error){
                error=document.createElement('div');
                error.classList.add("textoErrorRadio");
                contenedor.appendChild(error);
            }
            error.textContent=mensaje;
        }
        function limpiarErrorRadio(contenedor){
            let error=contenedor.querySelector('.textoErrorRadio');
            if(error){
                error.remove();
            }
        }
        //Funciones para editar el estilo del formulario si hay algún dato no válido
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
        const validarBoleta=(boleta)=>{
            const validez=/^\d{10}$/;
            return validez.test(boleta);
        }
        const validarPDF=(input)=>{
            if(!input.files||input.files.length===0){
                return false;
            }
            const archivo=input.files[0];
            return archivo.type==="application/pdf";
        }
        const validarNoLocker=(noLocker)=>{
            const validez=/^(100|[1-9][0-9]?)$/;
            return validez.test(noLocker);
        }
        const validarUsuario=(usuario)=>{
            const validez=/([A-Za-z].*?){5,}/;
            return validez.test(usuario);
        }
        const validarPwd=(pwd)=>{
            const validez=/^(?=.*[A-Za-z])(?=.*\d)(?=.*[!@#$%^&*()_+\-=[\]{};':"\\|,.<>/?]).{6,}$/;
            return validez.test(pwd);
        }
        function evaluarTipoTramite(){
            const tipoTramite=document.getElementsByName('tipoTramite');
            let seleccion=null;
            for(let i=0; i<tipoTramite.length; i++){
                if(tipoTramite[i].checked){
                    seleccion=tipoTramite[i].value;
                    break;
                }
            }
            return seleccion;
        }
        function procesarFormulario(event){
            const renovacion=document.getElementById('renovacion').checked;
            const primeraVez=document.getElementById('primeraVez').checked;
            event.preventDefault();
            const errores=document.querySelectorAll(".errorMensaje, .textoErrorRadio");
            if(errores.length!=0){
                const modalBody=document.getElementById("cuerpoModal");
                    modalBody.innerHTML = `
                        <p>Corrige los errores antes de continuar.</p>
                    `;
            }
            else
                document.solicitud.submit();
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>