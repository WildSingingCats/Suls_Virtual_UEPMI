<?php
require 'conexion.php';
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'profesor') { header("Location: index.php"); exit; }
$prof_id = $_SESSION['user_id'];

// Crear curso
if (isset($_POST['crear_curso'])) {
    $nombre = trim($_POST['nombre']);
    $desc   = trim($_POST['descripcion']);
    $stmt = $conn->prepare("INSERT INTO cursos (nombre, descripcion, profesor_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nombre, $desc, $prof_id);
    $stmt->execute();
}

// Abrir / Cerrar curso libremente
if (isset($_GET['toggle_curso'])) {
    $cid = intval($_GET['toggle_curso']);
    $conn->query("UPDATE cursos SET estado = IF(estado='abierto', 'cerrado', 'abierto') WHERE id = $cid AND profesor_id = $prof_id");
    header("Location: panel_profesor.php"); exit;
}

// Subir Material, Tarea o Evaluación
if (isset($_POST['crear_actividad'])) {
    $curso_id = intval($_POST['curso_id']);
    $titulo   = trim($_POST['titulo']);
    $tipo     = $_POST['tipo'];
    $desc     = trim($_POST['descripcion']);
    $ruta_archivo = "";

    if (!empty($_FILES['archivo']['name'])) {
        $nombre_archivo = time() . "_" . basename($_FILES['archivo']['name']);
        $ruta_destino = "uploads/" . $nombre_archivo;
        if (move_uploaded_file($_FILES['archivo']['tmp_name'], $ruta_destino)) {
            $ruta_archivo = $ruta_destino;
        }
    }

    $stmt = $conn->prepare("INSERT INTO actividades (curso_id, titulo, tipo, descripcion, archivo_ruta) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("issss", $curso_id, $titulo, $tipo, $desc, $ruta_archivo);
    $stmt->execute();
}

// Puntuar entrega de estudiante
if (isset($_POST['calificar'])) {
    $entrega_id = intval($_POST['entrega_id']);
    $nota       = floatval($_POST['calificacion']);
    $comentario = trim($_POST['comentario']);
    $stmt = $conn->prepare("UPDATE entregas SET calificacion = ?, comentario_profesor = ? WHERE id = ?");
    $stmt->bind_param("dsi", $nota, $comentario, $entrega_id);
    $stmt->execute();
}

$mis_cursos = $conn->query("SELECT * FROM cursos WHERE profesor_id = $prof_id");
$entregas = $conn->query("
    SELECT e.*, u.nombre AS estudiante, u.cedula AS cedula_est, a.titulo AS actividad, a.tipo, c.nombre AS curso 
    FROM entregas e
    JOIN usuarios u ON e.estudiante_id = u.id
    JOIN actividades a ON e.actividad_id = a.id
    JOIN cursos c ON a.curso_id = c.id
    WHERE c.profesor_id = $prof_id
    ORDER BY e.fecha_entrega DESC
");
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Profesor</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; background: #f4f6f9; }
        header { background: #2b6cb0; color: white; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center; }
        header a { color: #fed7d7; text-decoration: none; font-weight: bold; }
        .container { max-width: 1100px; margin: 20px auto; padding: 0 20px; }
        .card { background: white; padding: 20px; border-radius: 8px; box-shadow: 0 2px 6px rgba(0,0,0,0.08); margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e2e8f0; padding: 10px; text-align: left; }
        th { background: #edf2f7; }
        input, select, textarea, button { padding: 8px; margin: 5px 0; }
        .badge-open { background: #c6f6d5; color: #22543d; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
        .badge-closed { background: #fed7d7; color: #742a2a; padding: 4px 8px; border-radius: 4px; font-weight: bold; }
    </style>
</head>
<body>
<header>
    <div><strong>Panel Profesor</strong> | <?= htmlspecialchars($_SESSION['nombre']) ?> (C.I: <?= htmlspecialchars($_SESSION['cedula']) ?>)</div>
    <a href="logout.php">Cerrar Sesión</a>
</header>

<div class="container">
    <div class="card">
        <h3>1. Mis Cursos (Abrir / Cerrar)</h3>
        <form method="POST">
            <input type="text" name="nombre" placeholder="Nombre del curso (Ej: Matemáticas 3er Año)" required style="width: 30%;">
            <input type="text" name="descripcion" placeholder="Descripción breve" style="width: 45%;">
            <button type="submit" name="crear_curso">Crear Curso</button>
        </form>
        <table>
            <tr><th>Curso</th><th>Descripción</th><th>Estado</th><th>Control</th></tr>
            <?php while ($c = $mis_cursos->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($c['nombre']) ?></strong></td>
                <td><?= htmlspecialchars($c['descripcion']) ?></td>
                <td><span class="<?= $c['estado']=='abierto' ? 'badge-open' : 'badge-closed' ?>"><?= strtoupper($c['estado']) ?></span></td>
                <td><a href="?toggle_curso=<?= $c['id'] ?>"><?= $c['estado']=='abierto' ? 'Cerrar Curso' : 'Abrir Curso' ?></a></td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>

    <div class="card">
        <h3>2. Publicar Material, Tarea o Evaluación</h3>
        <form method="POST" enctype="multipart/form-data">
            <select name="curso_id" required>
                <option value="">Seleccione un curso abierto...</option>
                <?php
                $cursos_abiertos = $conn->query("SELECT id, nombre FROM cursos WHERE profesor_id = $prof_id AND estado = 'abierto'");
                while ($ca = $cursos_abiertos->fetch_assoc()):
                ?>
                    <option value="<?= $ca['id'] ?>"><?= htmlspecialchars($ca['nombre']) ?></option>
                <?php endwhile; ?>
            </select>
            <select name="tipo" required>
                <option value="material">Material de Estudio (Guía/PDF)</option>
                <option value="tarea">Tarea para Estudiantes</option>
                <option value="evaluacion">Evaluación / Examen</option>
            </select>
            <input type="text" name="titulo" placeholder="Título de la actividad" required style="width: 40%;">
            <br>
            <textarea name="descripcion" placeholder="Instrucciones para los estudiantes..." rows="2" style="width: 98%;"></textarea>
            <br>
            <label>Adjuntar Archivo (opcional): </label>
            <input type="file" name="archivo">
            <button type="submit" name="crear_actividad">Publicar en el Aula</button>
        </form>
    </div>

    <div class="card">
        <h3>3. Entregas de Estudiantes y Calificaciones</h3>
        <table>
            <tr><th>Curso</th><th>Actividad</th><th>Estudiante (Cédula)</th><th>Archivo</th><th>Calificación (0-20)</th></tr>
            <?php while ($e = $entregas->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($e['curso']) ?></td>
                <td>[<?= strtoupper($e['tipo']) ?>] <?= htmlspecialchars($e['actividad']) ?></td>
                <td><?= htmlspecialchars($e['estudiante']) ?><br><small>C.I: <?= htmlspecialchars($e['cedula_est']) ?></small></td>
                <td><a href="<?= htmlspecialchars($e['archivo_ruta']) ?>" download>Descargar Entrega</a></td>
                <td>
                    <form method="POST" style="display:flex; gap:5px; align-items:center;">
                        <input type="hidden" name="entrega_id" value="<?= $e['id'] ?>">
                        <input type="number" step="0.01" min="0" max="20" name="calificacion" value="<?= $e['calificacion'] ?>" placeholder="Nota" style="width:70px;" required>
                        <input type="text" name="comentario" value="<?= htmlspecialchars($e['comentario_profesor'] ?? '') ?>" placeholder="Observación" style="width:130px;">
                        <button type="submit" name="calificar">Guardar</button>
                    </form>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
</div>
</body>
</html>
