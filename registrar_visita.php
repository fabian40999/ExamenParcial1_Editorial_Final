<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  exit('Método no permitido');
}

$nombre = trim($_POST['nombreVisita'] ?? '');
$motivo = trim($_POST['motivo'] ?? '');
$area = trim($_POST['area'] ?? '');

if (!$nombre || !$motivo || !$area) {
  exit('Todos los campos son obligatorios');
}

$sql = "INSERT INTO visitas (nombre, motivo, area) 
        VALUES (:nombre, :motivo, :area)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  'nombre' => $nombre,
  'motivo' => $motivo,
  'area'   => $area
]);

header('Location: index.html?visita=ok');
exit;
?>
