<?php
    session_start();
    if(!isset($_SESSION['usuario'])){
        header("Location: ../loginAdmin.html");
        exit();
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LockESCOM | Inicio</title>
    <link rel="icon" href="../imgs/icono.ico">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="../css/estilos.css?v=1.2">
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
                        <a href="inicio.php" class="nav-link">Inicio</a>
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
    <!-- SLIDER -->
    <div id="carouselExampleIndicators" class="carousel slide mt-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Slide 1"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="1" aria-label="Slide 2"></button>
            <button type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide-to="2" aria-label="Slide 3"></button>
        </div>
        <div class="carousel-inner">
            <div class="carousel-item active">
                <a href="https://www.escom.ipn.mx" target="_blank">
                    <img src="../imgs/frenteESCOM.jpg" class="d-block w-100" alt="Vista de ESCOM">
                </a>
                <div class="carousel-caption">
                    <h5>ESCOM de Día</h5>
                    <p>Explora el campus durante el día.</p>
                </div>
            </div>
            <div class="carousel-item">
                <a href="https://www.facebook.com/story.php?story_fbid=1075721117678438&id=100057216799791&rdid=xO7hqocSW9lNdqxP" target="_blank">
                    <img src="../imgs/Noticia1.jpeg" class="d-block w-100" alt="Noticia 1">
                </a>
            </div>
            <div class="carousel-item">
                <a href="https://www.facebook.com/story.php?story_fbid=1074519894465227&id=100057216799791&rdid=0Vsdlvnhf0IMC5BO" target="_blank">
                    <img src="../imgs/Noticia2.jpeg" class="d-block w-100" alt="Noticia 2">
                </a>
            </div>
        </div>
        <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
            <span class="carousel-control-prev-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Anterior</span>
        </button>
        <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
            <span class="carousel-control-next-icon" aria-hidden="true"></span>
            <span class="visually-hidden">Siguiente</span>
        </button>
    </div>
    </br>
    <!-- NOTICIAS -->
    <div class="NoticiasBottom">
        <div class="Los position-relative mx-2">
          <img src="../imgs/A.jpg" class="card-img-top" alt="NoticiaA">
          <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Resultados</h5>
            <p class="card-text">¡Ya puedes consultar los resultados de las convocatorias de becas!</p>
            <a href="https://www.sibec.ipn.mx" class="btn btn-primary" target="_blank">Consulta los resultados en SiBEc</a>
          </div>
        </div>
        <div class="Los position-relative mx-2">
          <img src="../imgs/B.jpg" class="card-img-top" alt="NoticiaB">
          <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Los aspirantes a formar la terna para elegir al Director de la ESCOM</h5>
            <p class="card-text">
              - Dr. Israel Salas Ramírez<br>
              - M. en C. Iván Giovanny Mosso García<br>
              - Dr. Edgardo Adrián Franco Martínez<br>
            </p>
            <a href="https://www.escom.ipn.mx/ternas/direccion2024.html" class="btn btn-primary" target="_blank">Consulta su CV, Motivos y Plan de Trabajo</a>
          </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/C.jpg" class="card-img-top" alt="NoticiaC">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
              <h5 class="card-title">Día del Ingeniero en Sistemas Computacionales</h5>
              <p class="card-text">
                El 22/11 celebramos a aquellos que con su creatividad, lógica y pasión por la tecnología, conectan ideas, soluciones y sueños con el futuro. ¡Feliz Día Internacional del Ingeniero en Sistemas a todos nuestros queridos politécnicos que día a día construyen el futuro digital!
              </p>
            </div>
          </div>
<!-- --------------------------------------------------------------Noticias Añadidas--------------------------------------------------------------- -->
        <div class="Los position-relative mx-2">
            <img src="../imgs/posada.jpg" class="card-img-top" alt="NoticiaD">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Posada IPN</h5>
            <p class="card-text">¡Ven a la posada Politécnica!</p>
            <a href="https://www.facebook.com/share/p/1A1cAdTbqU/" class="btn btn-primary" target="_blank">Click para mas información</a>
            </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/huawei.jpg" class="card-img-top" alt="NoticiaB">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Competencia Huawei ICT 2024-2025.</h5>
            <p class="card-text"></p>
            <a href="https://www.facebook.com/share/p/19pvG1Gzmy/" class="btn btn-primary" target="_blank">Conoce más sobre la Competencia Huawei ICT 2024-2025.</a>
            </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/ipnapp.jpg" class="card-img-top" alt="NoticiaB">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">¿Ya conoces la app IPN?</h5>
            <p class="card-text">¡Disponible para Android y IOS!</p>
            <a href="https://play.google.com/store/apps/details?id=com.ipnmx.AppIPN&pcampaignid=web_share" class="btn btn-primary" target="_blank">Descarga para Android</a><br>
            <a href="https://apps.apple.com/mx/app/ipn-oficial/id1627277737" class="btn btn-primary" target="_blank">Descarga para IOS</a>
            </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/gaceta.jpg" class="card-img-top" alt="NoticiaB">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Escucha la Gaceta Politécnica en ivoox</h5>
            <p class="card-text">¡Ya Disponible!</p>
            <a href="https://www.ivoox.com/podcast-gaceta-politecnica_sq_f12456329_1.html" class="btn btn-primary" target="_blank">Ir a escuchar</a><br>
            </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/tiktok.jpg" class="card-img-top" alt="NoticiaB">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">El IPN ya tiene Nueva cuenta oficial de Tik Tok</h5>
            <p class="card-text">¡Siguenos para estar al tanto de las ultimas novedades dentrop del IPN!</p>
            <a href="https://www.tiktok.com/@ipn.oficial?is_from_webapp=1&sender_device=pc" class="btn btn-primary" target="_blank">¡Siguenos!</a><br>
            </div>
        </div>
        <div class="Los position-relative mx-2">
            <img src="../imgs/credencial egresado.png" class="card-img-top" alt="NoticiaB">
            <div class="contenidoNoticia position-absolute d-flex flex-column justify-content-center align-items-center">
            <h5 class="card-title">Credencial de Egresado del IPN</h5>
            <p class="card-text">Tramíta tu credencial de egresado para obtener múltiples benefícios</p>
            <a href="https://www.ipn.mx/dess/egresados/credencial.html" class="btn btn-primary" target="_blank">Tramitar</a><br>
            </div>
        </div>
        
    </div><br>
<!-- --------------------------------------------------------------Mapa--------------------------------------------------------------- -->
    <div id="mapa">
        <h4>¿Cómo llegar?</h4>
        <iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d1207.6262582714683!2d-99.1463410126018!3d19.504615042118076!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x85d1f94c06d75fd7%3A0x3fe1567da2190ac9!2sESCOM%20-%20Escuela%20Superior%20de%20C%C3%B3mputo%20-%20IPN!5e0!3m2!1ses-419!2smx!4v1735520050934!5m2!1ses-419!2smx" 
            width="600" 
            height="450" 
            style="border:0;" 
            allowfullscreen="" 
            loading="lazy" 
            referrerpolicy="no-referrer-when-downgrade">
        </iframe>
    </div>
      
    <!-- FOOTER -->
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>