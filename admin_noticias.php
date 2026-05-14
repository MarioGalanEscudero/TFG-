<?php
session_start();
include "php/conexion.php"; // Verifica que la ruta a tu conexion sea correcta

// SEGURIDAD: Si no es admin, lo mandamos al inicio
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.html");
    exit();
}

// Lógica para ELIMINAR NOTICIA
if (isset($_GET['eliminar_n'])) {
    $id = intval($_GET['eliminar_n']);
    $conn->query("DELETE FROM noticias WHERE id = $id");
    header("Location: admin_noticias.php");
}

// Lógica para ELIMINAR COMENTARIO
if (isset($_GET['eliminar_c'])) {
    $id = intval($_GET['eliminar_c']);
    $conn->query("DELETE FROM comentarios WHERE id = $id");
    header("Location: admin_noticias.php");
}

$noticias = $conn->query("SELECT * FROM noticias ORDER BY id DESC");
// Asegúrate de que tu tabla se llame 'comentarios'
$comentarios = $conn->query("SELECT * FROM comentarios ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Admin - MultiSport</title>
    <link rel="stylesheet" href="style.css">
    <style>
        .container-admin { padding: 40px; max-width: 1100px; margin: auto; }
        .tabla-admin { width: 100%; border-collapse: collapse; background: white; margin-bottom: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .tabla-admin th, .tabla-admin td { padding: 12px; border: 1px solid #ddd; text-align: left; }
        .tabla-admin th { background: #1a1a1a; color: white; }
        .btn-add { background: #28a745; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; margin-bottom: 20px; }
        .btn-del { color: #e21b1b; font-weight: bold; text-decoration: none; }
        .btn-edit { color: #007bff; font-weight: bold; text-decoration: none; margin-right: 10px; }
    </style>
</head>
<body>
    <header>
        <div class="logo">MSC ADMIN</div>
        <h1>Gestión de Contenido</h1>
        <div class="auth"><a href="index.html" style="color:white">Volver a la Web</a></div>
    </header>

    <div class="container-admin">
        <h2>Noticias</h2>
        <a href="php/crear_noticia.php" class="btn-add"> + Publicar Noticia</a>
        <table class="tabla-admin">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($n = $noticias->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $n['titulo']; ?></td>
                    <td>
                        <a href="php/editar_noticia.php?id=<?php echo $n['id']; ?>" class="btn-edit">Editar</a>
                        <a href="?eliminar_n=<?php echo $n['id']; ?>" class="btn-del" onclick="return confirm('¿Eliminar noticia?')">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2>Comentarios Recientes</h2>
        <table class="tabla-admin">
            <thead>
                <tr>
                    <th>Usuario</th>
                    <th>Mensaje</th>
                    <th>Acción</th>
                </tr>
            </thead>
            <tbody>
                <?php while($c = $comentarios->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $c['usuario_nombre']; ?></td>
                    <td><?php echo $c['texto']; ?></td>
                    <td>
                        <a href="?eliminar_c=<?php echo $c['id']; ?>" class="btn-del" onclick="return confirm('¿Eliminar comentario?')">Borrar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</body>
</html>