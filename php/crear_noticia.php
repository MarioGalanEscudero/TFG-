<?php
session_start();
include "conexion.php";

// 1. SEGURIDAD: Solo admin puede entrar
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.html");
    exit();
}

// 2. LÓGICA DE GUARDADO: Se ejecuta al pulsar "Publicar Noticia"
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $titulo = $_POST['titulo'];
    $descripcion = $_POST['descripcion'];
    $contenido = $_POST['contenido'];
    $competicion_id = $_POST['competicion_id'];
    $imagen = "img/" . $_POST['imagen']; 

    $sql = "INSERT INTO noticias (titulo, descripcion, contenido, imagen, competicion_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssi", $titulo, $descripcion, $contenido, $imagen, $competicion_id);
    
    if ($stmt->execute()) {
        header("Location: ../admin_noticias.php");
        exit();
    } else {
        $error = "Error al guardar en la base de datos.";
    }
}

// 3. CONSULTA DINÁMICA: Traer todas las competiciones de la DB
$query_competiciones = "SELECT id, nombre FROM competiciones ORDER BY nombre ASC";
$result_competiciones = $conn->query($query_competiciones);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Publicar Noticia - MSC</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        .admin-form-container { max-width: 800px; margin: 50px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 0 15px rgba(0,0,0,0.1); font-family: sans-serif; }
        .admin-form-container h2 { border-bottom: 2px solid #e21b1b; padding-bottom: 10px; margin-bottom: 20px; color: #333; }
        label { display: block; margin-bottom: 5px; font-weight: bold; color: #555; }
        input, textarea, select { width: 100%; padding: 12px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 4px; box-sizing: border-box; font-size: 16px; }
        .btn-save { background: #e21b1b; color: white; border: none; padding: 15px; cursor: pointer; font-weight: bold; width: 100%; border-radius: 4px; transition: 0.3s; }
        .btn-save:hover { background: #b11515; }
        .btn-cancel { display: block; text-align: center; margin-top: 15px; color: #888; text-decoration: none; }
        .btn-cancel:hover { color: #333; }
    </style>
</head>
<body>

    <div class="admin-form-container">
        <h2>Publicar Nueva Noticia</h2>
        
        <?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

        <form method="POST">
            <label>Título de la noticia</label>
            <input type="text" name="titulo" placeholder="Ej: Mbappé ficha por el Madrid" required>

            <label>Descripción corta (Resumen)</label>
            <textarea name="descripcion" placeholder="Aparecerá en la tarjeta de la página principal..." rows="3" required></textarea>

            <label>Cuerpo de la noticia</label>
            <textarea name="contenido" placeholder="Escribe aquí todo el texto detallado..." rows="10" required></textarea>
            
            <label>Nombre del archivo de imagen</label>
            <input type="text" name="imagen" placeholder="ejemplo: foto_noticia.jpg" required>
            
            <label>Vincular a Competición:</label>
            <select name="competicion_id" required>
                <option value="">-- Selecciona la competición --</option>
                <?php while($row = $result_competiciones->fetch_assoc()): ?>
                    <option value="<?php echo $row['id']; ?>">
                        <?php echo htmlspecialchars($row['nombre']); ?>
                    </option>
                <?php endwhile; ?>
            </select>
            
            <button type="submit" class="btn-save">Publicar Noticia Ahora</button>
            <a href="../admin_noticias.php" class="btn-cancel">Cancelar y volver al panel</a>
        </form>
    </div>

</body>
</html>