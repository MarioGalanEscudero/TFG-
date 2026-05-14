<?php
session_start();
include "conexion.php";

// 1. SEGURIDAD: Solo admin
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.html");
    exit();
}

// 2. OBTENER LA NOTICIA: Sacamos el ID de la URL y buscamos sus datos
if (!isset($_GET['id'])) {
    header("Location: ../admin_noticias.php");
    exit();
}

$id_noticia = intval($_GET['id']);
$query_noticia = "SELECT * FROM noticias WHERE id = $id_noticia";
$result_n = $conn->query($query_noticia);
$n = $result_n->fetch_assoc();

if (!$n) {
    die("La noticia no existe.");
}

// 3. LÓGICA DE ACTUALIZACIÓN: Se ejecuta al pulsar "Guardar Cambios"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $contenido = $_POST['contenido'];
    $competicion_id = $_POST['competicion_id'];
    // La imagen es opcional: si no pones nada, se queda la que estaba
    $imagen_input = $_POST['imagen'];
    $imagen_final = !empty($imagen_input) ? "img/" . $imagen_input : $n['imagen'];

    $sql_update = "UPDATE noticias SET titulo=?, descripcion=?, contenido=?, imagen=?, competicion_id=? WHERE id=?";
    $stmt = $conn->prepare($sql_update);
    $stmt->bind_param("ssssii", $titulo, $descripcion, $contenido, $imagen_final, $competicion_id, $id_noticia);
    
    if ($stmt->execute()) {
        header("Location: ../admin_noticias.php");
        exit();
    } else {
        $error = "Error al actualizar la noticia.";
    }
}

// 4. CONSULTA DINÁMICA: Para el desplegable de competiciones
$query_comp = "SELECT id, nombre FROM competiciones ORDER BY nombre ASC";
$result_comp = $conn->query($query_comp);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Noticia - MSC</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-form-container { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); font-family: sans-serif; }
        .admin-form-container h2 { border-bottom: 2px solid #007bff; padding-bottom: 10px; margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 16px; }
        .btn-update { background: #007bff; color: white; border: none; padding: 15px; cursor: pointer; font-weight: bold; width: 100%; border-radius: 4px; transition: 0.3s; }
        .btn-update:hover { background: #0056b3; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
        .current-img { font-size: 13px; color: #666; margin-top: -15px; margin-bottom: 20px; }
    </style>
</head>
<body>

    <div class="admin-form-container">
        <h2>Editar Noticia #<?php echo $id_noticia; ?></h2>
        
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <label>Título de la noticia</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($n['titulo']); ?>" required>

            <label>Descripción corta (Resumen)</label>
            <textarea name="descripcion" rows="3" required><?php echo htmlspecialchars($n['descripcion']); ?></textarea>

            <label>Cuerpo de la noticia</label>
            <textarea name="contenido" rows="10" required><?php echo htmlspecialchars($n['contenido']); ?></textarea>
            
            <label>Nombre del archivo de imagen (Dejar vacío para no cambiar)</label>
            <input type="text" name="imagen" placeholder="ejemplo: nueva_foto.jpg">
            <p class="current-img">Imagen actual: <?php echo $n['imagen']; ?></p>
            
            <label>Vincular a Competición:</label>
            <select name="competicion_id" required>
                <?php while($row = $result_comp->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>" <?php echo ($row['id'] == $n['competicion_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($row['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <button type="submit" class="btn-update">Guardar Cambios</button>
            <a href="../admin_noticias.php" class="btn-cancel">Cancelar y volver sin cambios</a>
        </form>
    </div>

</body>
</html>