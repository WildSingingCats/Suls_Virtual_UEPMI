<?php
require 'conexion.php';
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, nombre, password, rol FROM usuarios WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $res = $stmt->get_result();

    if ($user = $res->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['nombre']  = $user['nombre'];
            $_SESSION['rol']     = $user['rol'];

            if ($user['rol'] == 'admin') header("Location: panel_admin.php");
            elseif ($user['rol'] == 'profesor') header("Location: panel_profesor.php");
            else header("Location: panel_estudiante.php");
            exit;
        } else {
            $error = "Contraseña incorrecta.";
        }
    } else {
        $error = "Usuario no encontrado.";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Aula Virtual - Acceso</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f2f5; display: flex; justify-content: center; align-items: center; height: 100vh; margin: 0; }
        .login-box { background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); width: 340px; }
        h2 { text-align: center; color: #1a365d; margin-bottom: 20px; }
        input { width: 100%; padding: 10px; margin: 8px 0 15px; border: 1px solid #ccc; border-radius: 4px; box-sizing: border-box; }
        button { width: 100%; padding: 10px; background: #2b6cb0; color: white; border: none; border-radius: 4px; font-size: 16px; cursor: pointer; }
        button:hover { background: #2c5282; }
        .error { color: red; font-size: 14px; text-align: center; margin-bottom: 10px; }
        .info { font-size: 12px; color: #555; margin-top: 15px; background: #edf2f7; padding: 10px; border-radius: 4px; }
    </style>
</head>
<body>
    <div class="login-box">
        <h2>Aula Virtual Secundaria</h2>
        <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>
        <form method="POST">
            <label>Correo Institucional:</label>
            <input type="email" name="email" required placeholder="usuario@escuela.com">
            <label>Contraseña:</label>
            <input type="password" name="password" required placeholder="••••••">
            <button type="submit">Iniciar Sesión</button>
        </form>
        <div class="info">
            <strong>Cuentas Piloto (Clave: 123456):</strong><br>
            • Admin: admin@escuela.com<br>
            • Prof: profesor@escuela.com<br>
            • Est: estudiante@escuela.com
        </div>
    </div>
</body>
</html>
