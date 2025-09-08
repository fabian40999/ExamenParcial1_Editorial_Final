<?php
require_once 'conexion.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['nuevo_usuario'] ?? '');
    $password = trim($_POST['nueva_password'] ?? '');

    if (empty($usuario) || empty($password)) {
        echo "<script>
                alert('⚠️ Por favor llena todos los campos');
                window.location.href = 'index.html';
              </script>";
        exit;
    }

    $stmt = $pdo->prepare("SELECT * FROM usuarios2 WHERE usuario = :usuario");
    $stmt->execute(['usuario' => $usuario]);
    if ($stmt->fetch()) {
        echo "<script>
                alert('❌ El usuario ya existe');
                window.location.href = 'index.html';
              </script>";
        exit;
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $insert = $pdo->prepare("INSERT INTO usuarios2 (usuario, password) VALUES (:usuario, :password)");
    if ($insert->execute(['usuario' => $usuario, 'password' => $hash])) {
        echo "<script>
                alert('✅ Usuario creado correctamente');
                window.location.href = 'index.html';
              </script>";
    } else {
        echo "<script>
                alert('❌ Error al crear usuario');
                window.location.href = 'index.html';
              </script>";
    }
} else {
    echo "<script>
            alert('❌ Método no permitido');
            window.location.href = 'index.html';
          </script>";
    exit;
}
?>
