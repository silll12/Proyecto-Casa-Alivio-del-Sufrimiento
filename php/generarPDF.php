<?php
    require("../fpdf/fpdf.php");
    session_start();
    if(!isset($_SESSION['boleta'])){
        header("Location: ../loginAcuse.html");
        exit();
    }
    $conexion=mysqli_connect("localhost", "root", "", "lockscom");
    mysqli_set_charset($conexion, "utf8");

    if($conexion->connect_error)
        die("Error en la conexión: " . $conexion->connect_error);

    class PDF extends FPDF
    {
        // Encabezado
        function Header()
        {
            // Imagen superior izquierda
            $this->Image('../imgs/logoipn.png', 15, 10, 20); // (x, y, width)
            // Imagen superior derecha
            $this->Image('../imgs/escudoESCOM.png', 170, 15, 25); // (x, y, width)

            // Título centrado
            $this->SetFont('Arial', 'B', 14);
            $this->SetY(15);
            $this->SetTextColor(0, 51, 102); // Azul marino
            $this->Cell(0, 10, utf8_decode('Instituto Politécnico Nacional'), 0, 1, 'C');
            $this->SetFont('Arial', 'I', 12);
            $this->SetTextColor(100, 100, 100); // Gris claro
            $this->Cell(0, 10, utf8_decode('Escuela Superior de Cómputo'), 0, 1, 'C');
            $this->Ln(10); // Espacio extra
        }

        // Pie de página
        function Footer()
        {
            $this->SetY(-15); // Posición 1.5 cm desde el fondo
            $this->SetFont('Arial', 'I', 8);
            $this->SetTextColor(150, 150, 150); // Gris muy claro
            $this->Cell(0, 10, 'Pagina ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
        }

        // Línea decorativa
        function DecorativeLine()
        {
            $this->SetDrawColor(100, 100, 100); // Gris claro
            $this->SetLineWidth(0.6);
            $this->Line(10, $this->GetY(), 200, $this->GetY());
            $this->Ln(8); // Espaciado después de la línea
        }
    }

    // Datos del alumno
    $boletaAlumno=$_SESSION['boleta'];
    $nombreCompleto =$_SESSION['nombre']." ".$_SESSION['apellido1']." ".$_SESSION['apellido2'];
    $periodo="Semestre 2024-2025/2 (febrero - agosto)";
    $numLocker=$_SESSION['numLocker'];
    $fechaGeneracion=date('d/m/Y'); // Fecha actual
    $correoAlumno=$_SESSION['correo'];
    $telefonoAlumno=$_SESSION['numTel'];

    // Crear PDF
    $pdf = new PDF('P', 'mm', 'A4');
    $pdf->AliasNBPages();
    $pdf->AddPage();

    // Título principal
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(50, 50, 50); // Gris oscuro
    $pdf->Cell(0, 10, utf8_decode("ACUSE DE ASIGNACIÓN DE CASILLERO"), 0, 1, 'C');
    $pdf->Ln(8);

    // Línea decorativa
    $pdf->DecorativeLine();

    // Sección: Datos del alumno
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(50, 50, 50); // Gris oscuro
    $pdf->Cell(0, 10, "Datos del Alumno", 0, 1, 'C');
    $pdf->Ln(5);

    // Información centrada y separada
    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetTextColor(0, 0, 0); // Negro

    $margenX = 37;
    $separacion = 13;

    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, "Boleta:", 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, $boletaAlumno, 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, "Nombre:", 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, utf8_decode($nombreCompleto), 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, "Periodo de Uso:", 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, $periodo, 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, utf8_decode("Correo Electrónico:"), 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, $correoAlumno, 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, utf8_decode("Teléfono:"), 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, $telefonoAlumno, 0, 1, 'L');

    $pdf->SetFont('Arial', 'B', 12);
    $pdf->SetX($margenX);
    $pdf->Cell(60, $separacion, utf8_decode("Fecha de Generación:"), 0, 0, 'R');
    $pdf->SetFont('Arial', '', 12);
    $pdf->Cell(100, $separacion, $fechaGeneracion, 0, 1, 'L');
    $pdf->Ln(10);

    // Línea decorativa
    $pdf->DecorativeLine();

    // Sección: Casillero asignado
    $pdf->SetFont('Arial', 'B', 14);
    $pdf->SetTextColor(50, 50, 50); // Gris oscuro
    $pdf->Cell(0, 10, "Casillero Asignado", 0, 1, 'C');
    $pdf->SetFont('Arial', 'B', 16);
    $pdf->SetTextColor(220, 20, 60); // Rojo oscuro
    $pdf->Cell(0, 10, utf8_decode("Número: ") . $numLocker, 0, 1, 'C');
    $pdf->Ln(10);

    // Mensaje adicional centrado
    $pdf->SetFont('Arial', '', 10);
    $pdf->SetTextColor(0, 0, 0);
    $pdf->SetX(8);
    $pdf->MultiCell(0, 6, "Regulaciones del uso del casillero:\n\n- El casillero es de uso exclusivo del alumno asignado.\n- No esta permitido compartir o subarrendar el casillero.\n- Cualquier problema con el casillero debe reportarse a Servicios Escolares.", 0, 'C');



    // Firma
    $pdf->SetY(-41); // Cerca del pie de página
    $pdf->SetFont('Arial', 'I', 12);
    $pdf->Cell(0, 10, "_____________________________", 0, 1, 'C');
    $pdf->Cell(0, 10, utf8_decode("Autorizado por la Subdirección académica"), 0, 1, 'C');

    // Salida del PDF
    $pdf->Output('I', $boletaAlumno.'.pdf'); // Descarga con el nombre basado en la boleta
?>