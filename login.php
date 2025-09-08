<?php
require_once 'conexion.php';
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = trim($_POST['usuario'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($usuario) || empty($password)) {
        echo "<script>
                alert('⚠️ Por favor llena todos los campos');
                window.location.href = 'index.html';
              </script>";
        exit;
    }

    // Buscar usuario en la BD
    $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE usuario = :usuario LIMIT 1");
    $stmt->bindParam(':usuario', $usuario);
    $stmt->execute();
    $user = $stmt->fetch();

    if ($user && $password === $user['password']) { // comparación texto plano
        // Guardar hora de acceso actual
        $update = $pdo->prepare("UPDATE usuarios SET hora_acceso = NOW() WHERE usuario = :usuario");
        $update->bindParam(':usuario', $usuario);
        $update->execute();

        // Iniciar sesión
        $_SESSION['usuario'] = $usuario;

        echo "<script>
                alert('✅ Acceso correcto');
                window.location.href = 'index.html';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('❌ Usuario o contraseña incorrectos');
                window.location.href = 'index.html';
              </script>";
        exit;
    }
} else {
    echo "<script>
            alert('❌ Método no permitido');
            window.location.href = 'index.html';
          </script>";
    exit;
}
?>
