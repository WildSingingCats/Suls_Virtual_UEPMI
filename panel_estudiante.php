<?php
require 'conexion.php';
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'estudiante') { header("Location: index.php"); exit; }
$est_id = $_SESSION['user_id'];
$mensaje = "";

// Subir entrega de tarea o evaluación
if (isset($_POST['subir_entrega'])) {
    $actividad_id = intval($_POST['actividad_id']);

    if (!empty($_FILES['archivo']['name'])) {
        $nombre_archivo = time() . "_ci_" . $_SESSION['cedula'] . "_" . basename($_FILES['archivo']['name']);
        $ruta_destino = "uploads/" . $nombre_archivo;

        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
            $stmt = $conn->prepare("INSERT INTO entregas (actividad_id, estudiante_id, archivo_ruta) VALUES (?, ?, ?)");
            $stmt->bind_param("iis", $actividad_id, $est_id, $ruta_destino);
            $stmt->execute();
            $mensaje = "Archivo enviado correctamente.";
        }
    }
}

$actividades = $conn->query("
    SELECT a.*, c.nombre AS curso, u.nombre AS profesor 
    FROM actividades a
    JOIN cursos c ON a.curso_id = c.id
    JOIN usuarios u ON c.profesor_id = u.id
    WHERE c.estado = 'abierto'
    ORDER BY a.fecha_creacion DESC
");

$mis_entregas = $conn->query("
    SELECT e.*, a.titulo AS actividad, c.nombre AS curso 
    FROM entregas e
    JOIN actividades a ON e.actividad_id = a.id
    JOIN cursos c ON a.curso_id = c.id
    WHERE e.estudiante_id = $est_id
    ORDER BY e.fecha_entrega DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Estudiante</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #2f855a; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fefcbf; text-decoration: none; font-weight: bold; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background: #edf2f7; }
        .alert { background: #c6f6d5; color: #22543d; padding: 10px; border-radius: 5px; margin-bottom: 15px; }
    </style>
</head>
<body>
<header>
    <div><strong>Aula Estudiante</strong> | <?= htmlspecialchars($_SESSION['nombre']) ?> (C.I: <?= htmlspecialchars($_SESSION['cedula']) ?>)</div>
    <a href="logout.php">Cerrar Sesión</a>
</header>

<div class="container">
    <?php if ($mensaje): ?><div class="alert"><?= $mensaje ?></div><?php endif; ?>

    <div class="card">
        <h3>Materiales, Tareas y Evaluaciones Disponibles (Cursos Abiertos)</h3>
        <table>
            <tr><th>Curso</th><th>Tipo</th><th>Título e Instrucciones</th><th>Archivo Docente</th><th>Subir Resolución</th></tr>
            <?php while ($a = $actividades->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($a['curso']) ?></strong><br><small>Prof. <?= htmlspecialchars($a['profesor']) ?></small></td>
                <td><?= strtoupper($a['tipo']) ?></td>
                <td>
                    <strong><?= htmlspecialchars($a['titulo']) ?></strong><br>
                    <small><?= htmlspecialchars($a['descripcion']) ?></small>
                </td>
                <td>
                    <?php if ($a['archivo_ruta']): ?>
                        <a href="<?= htmlspecialchars($a['archivo_ruta']) ?>" download>Descargar Archivo</a>
                    <?php else: ?>
                        Sin adjunto
                    <?php endif; ?>
                </td>
                <td>
                    <?php if ($a['tipo'] !== 'material'): ?>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="actividad_id" value="<?= $a['id'] ?>">
                            <input type="file" name="archivo" required>
                            <button type="submit" name="subir_entrega">Subir</button>
                        </form>
                    <?php else: ?>
                        <em>Solo lectura</em>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3>Mis Entregas y Calificaciones</h3>
        <table>
            <tr><th>Curso</th><th>Actividad</th><th>Mi Archivo</th><th>Calificación</th><th>Observación del Profesor</th></tr>
            <?php while ($me = $mis_entregas->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($me['curso']) ?></td>
                <td><?= htmlspecialchars($me['actividad']) ?></td>
                <td><a href="<?= htmlspecialchars($me['archivo_ruta']) ?>" download>Descargar mi envío</a></td>
                <td><strong><?= $me['calificacion'] !== null ? $me['calificacion'] . " / 20" : "Pendiente" ?></strong></td>
                <td><?= htmlspecialchars($me['comentario_profesor'] ?? '-') ?></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
