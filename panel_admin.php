<?php
require 'conexion.php';
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') { header("Location: index.php"); exit; }
$mensaje = "";

// Crear nuevo usuario por cédula
if (isset($_POST['crear_usuario'])) {
    $nombre = trim($_POST['nombre']);
    $cedula = trim($_POST['cedula']);
    $pass   = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $rol    = $_POST['rol'];

    $stmt = $conn->prepare("INSERT INTO usuarios (nombre, cedula, password, rol) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $nombre, $cedula, $pass, $rol);
    if ($stmt->execute()) {
        $mensaje = "Usuario registrado correctamente.";
    } else {
        $mensaje = "Error: La cédula ya está registrada.";
    }
}

// Eliminar usuario
if (isset($_GET['eliminar_user'])) {
    $id = intval($_GET['eliminar_user']);
    if ($id != $_SESSION['user_id']) {
        $conn->query("DELETE FROM usuarios WHERE id = $id");
    }
    header("Location: panel_admin.php"); exit;
}

// Eliminar curso
if (isset($_GET['eliminar_curso'])) {
    $id = intval($_GET['eliminar_curso']);
    $conn->query("DELETE FROM cursos WHERE id = $id");
    header("Location: panel_admin.php"); exit;
}

$usuarios = $conn->query("SELECT * FROM usuarios ORDER BY rol, nombre");
$cursos   = $conn->query("SELECT c.*, u.nombre AS profesor, u.cedula AS cedula_prof FROM cursos c LEFT JOIN usuarios u ON c.profesor_id = u.id");
$archivos_subidos = count(glob("uploads/*")) - 1;
if ($archivos_subidos < 0) $archivos_subidos = 0;
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Administrador</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #1a202c; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #feb2b2; text-decoration: none; font-weight: bold; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background: #edf2f7; }
        input, select, button { padding: 8px; margin-right: 8px; }
        .btn-del { color: red; text-decoration: none; font-weight: bold; }
        .stats { display: flex; gap: 20px; }
        .stat-box { background: #ebf8ff; padding: 15px; border-radius: 6px; flex: 1; border-left: 4px solid #3182ce; }
        .alert { background: #edf2f7; padding: 10px; border-radius: 5px; margin-bottom: 15px; font-weight: bold; }
    </style>
</head>
<body>
<header>
    <div><strong>Panel Administrador</strong> | <?= htmlspecialchars($_SESSION['nombre']) ?> (C.I: <?= htmlspecialchars($_SESSION['cedula']) ?>)</div>
    <a href="logout.php">Cerrar Sesión</a>
</header>

<div class="container">
    <?php if ($mensaje): ?><div class="alert"><?= htmlspecialchars($mensaje) ?></div><?php endif; ?>

    <div class="card">
        <h3>Estado del Sistema y Servidor</h3>
        <div class="stats">
            <div class="stat-box"><strong>Versión PHP:</strong> <?= phpversion() ?></div>
            <div class="stat-box"><strong>Servidor Web:</strong> <?= $_SERVER['SERVER_SOFTWARE'] ?></div>
            <div class="stat-box"><strong>Archivos en Servidor:</strong> <?= $archivos_subidos ?> archivos</div>
            <div class="stat-box"><strong>Espacio Libre Disco:</strong> <?= round(disk_free_space(".") / 1073741824, 2) ?> GB</div>
        </div>
    </div>

    <div class="card">
        <h3>Registrar Nuevo Usuario</h3>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre completo" required>
            <input type="text" name="cedula" placeholder="Número de Cédula" required>
            <input type="password" name="password" placeholder="Contraseña" required>
            <select name="rol">
                <option value="estudiante">Estudiante</option>
                <option value="profesor">Profesor</option>
                <option value="admin">Administrador</option>
            </select>
            <button type="submit" name="crear_usuario">Crear Usuario</button>
        </form>
    </div>

    <div class="card">
        <h3>Gestión de Usuarios</h3>
        <table>
            <tr><th>ID</th><th>Nombre</th><th>Cédula</th><th>Rol</th><th>Acción</th></tr>
            <?php while ($u = $usuarios->fetch_assoc()): ?>
            <tr>
                <td><?= $u['id'] ?></td>
                <td><?= htmlspecialchars($u['nombre']) ?></td>
                <td><strong><?= htmlspecialchars($u['cedula']) ?></strong></td>
                <td><?= strtoupper($u['rol']) ?></td>
                <td>
                    <?php if ($u['id'] != $_SESSION['user_id']): ?>
                        <a class="btn-del" href="?eliminar_user=<?= $u['id'] ?>" onclick="return confirm('¿Eliminar usuario?')">Eliminar</a>
                    <?php else: ?> (Sesión actual) <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3>Control Global de Cursos</h3>
        <table>
            <tr><th>ID</th><th>Curso</th><th>Profesor (Cédula)</th><th>Estado</th><th>Acción</th></tr>
            <?php while ($c = $cursos->fetch_assoc()): ?>
            <tr>
                <td><?= $c['id'] ?></td>
                <td><?= htmlspecialchars($c['nombre']) ?></td>
                <td><?= htmlspecialchars($c['profesor'] ?? 'Sin asignar') ?> (<?= htmlspecialchars($c['cedula_prof'] ?? '-') ?>)</td>
                <td><?= strtoupper($c['estado']) ?></td>
                <td><a class="btn-del" href="?eliminar_curso=<?= $c['id'] ?>" onclick="return confirm('¿Eliminar curso y todo su contenido?')">Eliminar Curso</a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
