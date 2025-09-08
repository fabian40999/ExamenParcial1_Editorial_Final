<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  exit('Método no permitido');
}

$nombre_evento = trim($_POST['nombre_evento'] ?? '');
$invitado = trim($_POST['invitado'] ?? '');

if (!$nombre_evento || !$invitado) {
  exit('Todos los campos son obligatorios');
}

$sql = "INSERT INTO eventos (nombre_evento, invitado) 
        VALUES (:evento, :invitado)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  'evento'   => $nombre_evento,
  'invitado' => $invitado
]);

header('Location: index.html?evento=ok');
exit;
?>
