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
                        <a href="inicioRenovacion.php" class="nav-link">Inicio</a>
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
            <ul>
                <li>Para que se respete la asignación de tu casillero, deberás escanear tu comprobante de pago en formato PDF y <strong>subirlo dentro de las primeras 24 horas posteriores a tu registro</strong>.</li>
                <li>Si no subes tu comprobante de pago, tu casillero será asignado a otro alumno y deberás esperar a que se te asigne otro (<strong>en caso de que haya disponibilidad</strong>).</li>
            </ul>
        </div>
    </div>
    <div id="subirPDF">
        <form name="acuerdosUsoLocker" onsubmit="validarPagoRenovacion()" method="post" action="procesarComprobantePago.php" enctype="multipart/form-data">  
            <br><br>
            <div class="mb-3">
                <label for="pago" class="form-label">Sube tu comprobante de pago (en formato PDF)</label>
                <input type="file" class="form-control w-100 mb-2" id="pago" accept=".pdf" name="pago" required>
            </div>
            <button type="button" class="btn btn-primary" onclick="validarPagoRenovacion()">Enviar</button>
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
        function validarPagoRenovacion(){
            const comprobante=document.getElementById('pago');
            let validez=true;

            if(!validarPDF(comprobante)){
                mostrarError(comprobante, "Debes subir un archivo PDF.");
                validez=false;
            }
            else
                limpiarError(comprobante);
            
            if(validez)
                document.acuerdosUsoLocker.submit();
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