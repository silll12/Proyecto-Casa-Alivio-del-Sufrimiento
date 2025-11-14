<?php
    session_start();
    if(!isset($_SESSION['boleta'])){
        header("Location: ../loginAcuse.html");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acuerdo de responsabilidades en el uso del casillero</title>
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
            <h3>Bienvenid@, <?php echo $_SESSION['nombre'];?></h3>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a href="inicio.php" class="nav-link">Inicio</a>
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
    <div id="acuerdoLocker" class="lista">
        <h2>ACUERDO DE RESPONSABILIDADES EN EL USO DEL CASILLERO 2025.</h2>
        <p>Se autoriza que utilices el casillero señalado durante el ciclo escolar <strong><u>febrero 2025 - agosto 2025</u></strong>,
            dentro de la Campaña de Procuración de Fondos.<br><br>
            La utilización de este servicio deberá realizarse de forma adecuada y manteniendo la imagen de
            orden y limpieza del plantel, por lo que <strong>por ningún motivo podrás:</strong></p><br>
        <ul class="lista">
            <li><strong>Compartir o traspasar </strong>el uso del casillero de manera directa.</li>
            <li><strong>Almacenar </strong>cualquier tipo de productos de comercialización.</li>
            <li><strong>Pintar o señalar </strong>el casillero.</li>
            <li><strong>Colocar </strong>calcomanías o distintivos.</li>
            <li><strong>Abrir </strong>el casillero por extravío de las llaves sin antes reportarlo a la Subdirección Administrativa.</li>
            <li><strong>Tener alimentos o bebidas </strong>que generen algún tipo de derramamiento o plaga.</li>
            <li><strong>Guardar </strong>bebidas alcohólicas o sustancias prohibidas.</li>
        </ul>
        <p>Cualquier incumplimiento de los puntos señalados será motivo de la suspensión inmediata del
            servicio y en caso de gravedad de la falta podrá ser turnado a la Comisión de Honor del Consejo
            Técnico Consultivo Escolar.<br><br>
            El uso del casillero será para resguardar material bibliográfico, académico, de laboratorio, deportivo,
            cultural y lo relacionado con tu actividad como estudiante dentro de la escuela.<br><br>
            No debes guardar en el interior objetos consideradas de alto valor:</p>
        <ul>
            <li>Laptops</li>
            <li>Tabletas</li>
            <li>Alhajas</li>
            <li>Dinero en efectivo</li>
            <li>Cámaras fotográficas, etc.</li>
        </ul>
        <p>Lo anterior debido a que no se puede garantizar totalmente seguridad de estos.</p><br>
        <form name="acuerdosUsoLocker" onsubmit="validarAcuerdoResp()" method="post" action="procesarComprobantePago.php" enctype="multipart/form-data">
            <div class="form-check form-check-inline" id="apartadoAcuerdo">
                <input class="form-check-input" type="checkbox" name="acuerdo" id="acuerdo" value="acuerdo">
                <label class="form-check-label" for="acuerdo">Acepto los acuerdos de uso del locker.</label>
            </div>
            <br><br>
            <div class="mb-3">
                <label for="pago" class="form-label">Comprobante de pago (subir un archivo PDF)</label>
                <input type="file" class="form-control w-50 mb-2" id="pago" accept=".pdf" name="pago" required>
            </div>
            <br>
            <button type="button" class="btn btn-primary" onclick="validarAcuerdoResp()">Enviar</button>
        </form>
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
        function validarAcuerdoResp(){
            const aceptarTerminos=document.getElementById('acuerdo').checked;
            const apartadoAcuerdo=document.getElementById('apartadoAcuerdo');
            const comprobante=document.getElementById('pago');
            let validez=true;
            if(!aceptarTerminos){
                muestraErrorRadio(apartadoAcuerdo, "Debe aceptar los acuerdos de uso de locker.");
                validez=false;
            }
            else
                limpiarErrorRadio(apartadoAcuerdo);

            if(!validarPDF(comprobante)){
                mostrarError(comprobante, "Debes subir un archivo PDF.");
                validez=false;
            }
            else
                limpiarError(comprobante);
            
            if(validez)
                document.acuerdosUsoLocker.submit();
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
        const validarPDF=(input)=>{
            if(!input.files||input.files.length===0){
                return false;
            }
            const archivo=input.files[0];
            return archivo.type==="application/pdf";
        }
    </script>
    <script src="../js/jquery-3.7.1.min.js"></script>
    <script src="../js/script.js" type="text/Javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js" integrity="sha384-0pUGZvbkm6XF6gxjEnlmuGrJXVbNuzT9qBBavbLwCsOGabYfZo0T0to5eqruptLy" crossorigin="anonymous"></script>
</body>
</html>