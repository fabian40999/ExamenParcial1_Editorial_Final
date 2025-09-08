<?php
require 'conexion.php';

$sql = "SELECT * FROM accesos ORDER BY fecha DESC";
$stmt = $pdo->query($sql);
$accesos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Reporte de Accesos</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 20px; }
    table { border-collapse: collapse; width: 100%; }
    th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    th { background-color: #333; color: white; }
  </style>
</head>
<body>
  <h1>Reporte de Accesos</h1>
  <table>
    <tr>
      <th>ID</th>
      <th>Identificador</th>
      <th>Tipo</th>
      <th>Acción</th>
      <th>Fecha</th>
    </tr>
    <?php foreach ($accesos as $a): ?>
      <tr>
        <td><?= htmlspecialchars($a['id']) ?></td>
        <td><?= htmlspecialchars($a['identificador']) ?></td>
        <td><?= htmlspecialchars($a['tipo']) ?></td>
        <td><?= htmlspecialchars($a['accion']) ?></td>
        <td><?= htmlspecialchars($a['fecha']) ?></td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
