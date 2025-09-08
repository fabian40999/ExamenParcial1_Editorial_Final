<?php
require 'conexion.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  exit('Método no permitido');
}

$identificador = trim($_POST['identificador'] ?? '');
$tipo = $_POST['tipo'] ?? '';
$accion = $_POST['accion'] ?? '';

if (!$identificador || !$tipo || !$accion) {
  exit('Todos los campos son obligatorios');
}

$sql = "INSERT INTO accesos (identificador, tipo, accion) 
        VALUES (:identificador, :tipo, :accion)";
$stmt = $pdo->prepare($sql);
$stmt->execute([
  'identificador' => $identificador,
  'tipo' => $tipo,
  'accion' => $accion
]);

header('Location: index.html?acceso=ok');
exit;
?>
