<?php
include("conexion.php");
$resultado = $conexion->query("SELECT * FROM recetas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Recetas Guardadas</title>
  <style>table{border-collapse:collapse;} td,th{border:1px solid #ccc;padding:8px;}</style>
</head>
<body>
  <h1>Recetas Guardadas</h1>
  <a href="index.php">Nueva Receta</a>
  <table>
    <tr>
      <th>ID</th>
      <th>Refacción (OD)</th>
      <th>Refacción (OI)</th>
      <th>RX Final (OD)</th>
      <th>RX Final (OI)</th>
      <th>Impresión Clínica</th>
      <th>Tratamiento</th>
      <th>Próxima Cita</th>
    </tr>
    <?php while($f = $resultado->fetch_assoc()){ ?>
    <tr>
      <td><?php echo $f['id']; ?></td>
      <td>
        Esf: <?php echo $f['od_ref_esfera']; ?><br>
        Cil: <?php echo $f['od_ref_cilindro']; ?><br>
        Eje: <?php echo $f['od_ref_eje']; ?><br>
        AV: <?php echo $f['od_ref_av']; ?><br>
        AE: <?php echo $f['od_ref_ae']; ?><br>
        Prisma: <?php echo $f['od_ref_prisma']; ?>
      </td>
      <td>
        Esf: <?php echo $f['oi_ref_esfera']; ?><br>
        Cil: <?php echo $f['oi_ref_cilindro']; ?><br>
        Eje: <?php echo $f['oi_ref_eje']; ?><br>
        AV: <?php echo $f['oi_ref_av']; ?><br>
        AE: <?php echo $f['oi_ref_ae']; ?><br>
        Prisma: <?php echo $f['oi_ref_prisma']; ?>
      </td>
      <td>
        Esf: <?php echo $f['od_esfera']; ?><br>
        Cil: <?php echo $f['od_cilindro']; ?><br>
        Eje: <?php echo $f['od_eje']; ?><br>
        AV: <?php echo $f['od_av']; ?><br>
        DP: <?php echo $f['od_dp']; ?>
      </td>
      <td>
        Esf: <?php echo $f['oi_esfera']; ?><br>
        Cil: <?php echo $f['oi_cilindro']; ?><br>
        Eje: <?php echo $f['oi_eje']; ?><br>
        AV: <?php echo $f['oi_av']; ?><br>
        DP: <?php echo $f['oi_dp']; ?>
      </td>
      <td><?php echo nl2br($f['impresion_clinica']); ?></td>
      <td><?php echo nl2br($f['tratamiento']); ?></td>
      <td><?php echo $f['proxima_cita']; ?></td>
    </tr>
    <?php } ?>
  </table>
</body>
</html>
