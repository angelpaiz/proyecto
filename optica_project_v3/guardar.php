<?php
include("conexion.php");

// Datos de REFRACCIÓN OD
$od_ref_esfera = isset($_POST['od_ref_esfera']) ? $conexion->real_escape_string($_POST['od_ref_esfera']) : '';
$od_ref_cilindro = isset($_POST['od_ref_cilindro']) ? $conexion->real_escape_string($_POST['od_ref_cilindro']) : '';
$od_ref_eje = isset($_POST['od_ref_eje']) ? $conexion->real_escape_string($_POST['od_ref_eje']) : '';
$od_ref_av = isset($_POST['od_ref_av']) ? $conexion->real_escape_string($_POST['od_ref_av']) : '';
$od_ref_ae = isset($_POST['od_ref_ae']) ? $conexion->real_escape_string($_POST['od_ref_ae']) : '';
$od_ref_prisma = isset($_POST['od_ref_prisma']) ? $conexion->real_escape_string($_POST['od_ref_prisma']) : '';

// Datos de REFRACCIÓN OI
$oi_ref_esfera = isset($_POST['oi_ref_esfera']) ? $conexion->real_escape_string($_POST['oi_ref_esfera']) : '';
$oi_ref_cilindro = isset($_POST['oi_ref_cilindro']) ? $conexion->real_escape_string($_POST['oi_ref_cilindro']) : '';
$oi_ref_eje = isset($_POST['oi_ref_eje']) ? $conexion->real_escape_string($_POST['oi_ref_eje']) : '';
$oi_ref_av = isset($_POST['oi_ref_av']) ? $conexion->real_escape_string($_POST['oi_ref_av']) : '';
$oi_ref_ae = isset($_POST['oi_ref_ae']) ? $conexion->real_escape_string($_POST['oi_ref_ae']) : '';
$oi_ref_prisma = isset($_POST['oi_ref_prisma']) ? $conexion->real_escape_string($_POST['oi_ref_prisma']) : '';

// Datos RX FINAL
$od_esfera = isset($_POST['od_esfera']) ? $conexion->real_escape_string($_POST['od_esfera']) : '';
$od_cilindro = isset($_POST['od_cilindro']) ? $conexion->real_escape_string($_POST['od_cilindro']) : '';
$od_eje = isset($_POST['od_eje']) ? $conexion->real_escape_string($_POST['od_eje']) : '';
$od_av = isset($_POST['od_av']) ? $conexion->real_escape_string($_POST['od_av']) : '';
$od_dp = isset($_POST['od_dp']) ? $conexion->real_escape_string($_POST['od_dp']) : '';

$oi_esfera = isset($_POST['oi_esfera']) ? $conexion->real_escape_string($_POST['oi_esfera']) : '';
$oi_cilindro = isset($_POST['oi_cilindro']) ? $conexion->real_escape_string($_POST['oi_cilindro']) : '';
$oi_eje = isset($_POST['oi_eje']) ? $conexion->real_escape_string($_POST['oi_eje']) : '';
$oi_av = isset($_POST['oi_av']) ? $conexion->real_escape_string($_POST['oi_av']) : '';
$oi_dp = isset($_POST['oi_dp']) ? $conexion->real_escape_string($_POST['oi_dp']) : '';

$impresion_clinica = isset($_POST['impresion_clinica']) ? $conexion->real_escape_string($_POST['impresion_clinica']) : '';
$tratamiento = isset($_POST['tratamiento']) ? $conexion->real_escape_string($_POST['tratamiento']) : '';
$proxima_cita = isset($_POST['proxima_cita']) ? $conexion->real_escape_string($_POST['proxima_cita']) : '';

$sql = "INSERT INTO recetas (
  od_ref_esfera, od_ref_cilindro, od_ref_eje, od_ref_av, od_ref_ae, od_ref_prisma,
  oi_ref_esfera, oi_ref_cilindro, oi_ref_eje, oi_ref_av, oi_ref_ae, oi_ref_prisma,
  od_esfera, od_cilindro, od_eje, od_av, od_dp,
  oi_esfera, oi_cilindro, oi_eje, oi_av, oi_dp,
  impresion_clinica, tratamiento, proxima_cita
) VALUES (
  '$od_ref_esfera', '$od_ref_cilindro', '$od_ref_eje', '$od_ref_av', '$od_ref_ae', '$od_ref_prisma',
  '$oi_ref_esfera', '$oi_ref_cilindro', '$oi_ref_eje', '$oi_ref_av', '$oi_ref_ae', '$oi_ref_prisma',
  '$od_esfera', '$od_cilindro', '$od_eje', '$od_av', '$od_dp',
  '$oi_esfera', '$oi_cilindro', '$oi_eje', '$oi_av', '$oi_dp',
  '$impresion_clinica', '$tratamiento', '$proxima_cita'
)";

if ($conexion->query($sql) === TRUE) {
    echo "Receta guardada correctamente. <a href='listar.php'>Ver recetas</a>";
} else {
    echo "Error: " . $conexion->error;
}
?>
