<?php include("conexion.php"); ?>
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <title>Receta Óptica - Selector de ojo</title>
  <style>
    label { display:inline-block; width:100px; }
    .eye-section { border:1px solid #ddd; padding:10px; margin-bottom:10px; display:none; }
  </style>
  <script>
    function mostrarSeccion() {
      const valor = document.getElementById('selectorOjo').value;
      document.getElementById('odSection').style.display = (valor === 'OD') ? 'block' : 'none';
      document.getElementById('oiSection').style.display = (valor === 'OI') ? 'block' : 'none';
      document.getElementById('odSection2').style.display = (valor === 'OD') ? 'block' : 'none';
      document.getElementById('oiSection2').style.display = (valor === 'OI') ? 'block' : 'none';
    }
  </script>
</head>
<body>
  <h1>Receta Óptica</h1>

  <form action="guardar.php" method="post">
    <h2>REFRACCIÓN</h2>

    <label>Seleccionar ojo:</label>
    <select id="selectorOjo" onchange="mostrarSeccion()">
      <option value=""></option>
      <option value="OD">Ojo Derecho (OD)</option>
      <option value="OI">Ojo Izquierdo (OI)</option>
    </select>

    <div class="eye-section" id="odSection">
      <h3>Ojo Derecho (OD)</h3>
      <label>Esfera:</label><input type="text" name="od_ref_esfera"><br>
      <label>Cilindro:</label><input type="text" name="od_ref_cilindro"><br>
      <label>Eje:</label><input type="text" name="od_ref_eje"><br>
      <label>AV:</label><input type="text" name="od_ref_av"><br>
      <label>AE:</label><input type="text" name="od_ref_ae"><br>
      <label>Prisma:</label><input type="text" name="od_ref_prisma"><br>
    </div>

    <div class="eye-section" id="oiSection">
      <h3>Ojo Izquierdo (OI)</h3>
      <label>Esfera:</label><input type="text" name="oi_ref_esfera"><br>
      <label>Cilindro:</label><input type="text" name="oi_ref_cilindro"><br>
      <label>Eje:</label><input type="text" name="oi_ref_eje"><br>
      <label>AV:</label><input type="text" name="oi_ref_av"><br>
      <label>AE:</label><input type="text" name="oi_ref_ae"><br>
      <label>Prisma:</label><input type="text" name="oi_ref_prisma"><br>
    </div>

    <h2>RX FINAL</h2>
    <div class="eye-section" id="odSection2">
      <h3>Ojo Derecho (OD)</h3>
      <label>Esfera:</label><input type="text" name="od_esfera"><br>
      <label>Cilindro:</label><input type="text" name="od_cilindro"><br>
      <label>Eje:</label><input type="text" name="od_eje"><br>
      <label>AV:</label><input type="text" name="od_av"><br>
      <label>DP:</label><input type="text" name="od_dp"><br>
    </div>

    <div class="eye-section" id="oiSection2">
      <h3>Ojo Izquierdo (OI)</h3>
      <label>Esfera:</label><input type="text" name="oi_esfera"><br>
      <label>Cilindro:</label><input type="text" name="oi_cilindro"><br>
      <label>Eje:</label><input type="text" name="oi_eje"><br>
      <label>AV:</label><input type="text" name="oi_av"><br>
      <label>DP:</label><input type="text" name="oi_dp"><br>
    </div>

    <h2>Impresión Clínica</h2>
    <textarea name="impresion_clinica" rows="3" cols="60"></textarea><br>

    <h2>Tratamiento</h2>
    <textarea name="tratamiento" rows="3" cols="60"></textarea><br>

    <h2>Próxima Cita</h2>
    <input type="text" name="proxima_cita"><br><br>

    <input type="submit" value="Guardar Receta">
  </form>

  <br><a href="listar.php">Ver Recetas Guardadas</a>
</body>
</html>