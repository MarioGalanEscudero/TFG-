<?php
session_start();
include "php/conexion.php"; // Verifica que la ruta a tu conexion sea correcta

// SEGURIDAD
if (!isset($_SESSION['rol']) || $_SESSION['rol'] !== 'admin') {
    header("Location: index.html");
    exit();
}

// ELIMINAR NOTICIA
if (isset($_GET['eliminar_n'])) {
    $id = intval($_GET['eliminar_n']);
    $conn->query("DELETE FROM noticias WHERE id = $id");
    header("Location: admin_noticias.php");
}

// ELIMINAR COMENTARIO
if (isset($_GET['eliminar_c'])) {
    $id = intval($_GET['eliminar_c']);
    $conn->query("DELETE FROM comentarios WHERE id = $id");
    header("Location: admin_noticias.php");
}

// CONSULTA DE NOTICIAS CON DEPORTE_ID PARA EL FILTRO
$noticias = $conn->query("SELECT n.*, c.deporte_id FROM noticias n JOIN competiciones c ON n.competicion_id = c.id ORDER BY n.id DESC");
$comentarios = $conn->query("SELECT c.*, u.nombre AS usuario_nombre FROM comentarios c INNER JOIN usuarios u ON c.usuario_id = u.id ORDER BY c.id DESC");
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

        /* ESTILOS DE LOS BOTONES DE FILTRADO Y NAVEGACIÓN */
        .acciones-superiores { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 10px; }
        .filtro-container { display: flex; gap: 10px; }
        .btn-filtro { background: #e0e0e0; color: #333; border: none; padding: 8px 15px; cursor: pointer; border-radius: 4px; font-weight: bold; transition: 0.2s; }
        .btn-filtro.active, .btn-filtro:hover { background: #1a1a1a; color: white; }
        
        .btn-comments-nav { background: #007bff; color: white; padding: 10px 15px; text-decoration: none; border-radius: 4px; display: inline-block; font-weight: bold; }
        
        html { scroll-behavior: smooth; }
    </style>
</head>
<body>
    <header>
        <div class="logo">MSC</div>
        <h1>Gestión de Contenido</h1>
        <div class="auth"><a href="index.html" style="color:white">Volver a la Web</a></div>
    </header>

    <div class="container-admin">
        <h2>Noticias</h2>
        
        <div class="acciones-superiores">
            <div>
                <a href="php/crear_noticia.php" class="btn-add" style="margin-bottom:0;"> + Publicar Noticia</a>
                <a href="#comentarios-seccion" class="btn-comments-nav">Ver Comentarios ↓</a>
            </div>
            
            <div class="filtro-container">
                <button class="btn-filtro active" onclick="filtrarNoticias('todas', this)">Todas</button>
                <button class="btn-filtro" onclick="filtrarNoticias('1', this)">Fútbol</button>
                <button class="btn-filtro" onclick="filtrarNoticias('2', this)">Baloncesto</button>
                <button class="btn-filtro" onclick="filtrarNoticias('3', this)">Tenis</button>
                <button class="btn-filtro" onclick="filtrarNoticias('4', this)">Motor</button>
            </div>
        </div>

        <table class="tabla-admin" id="tabla-noticias">
            <thead>
                <tr>
                    <th>Título</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php while($n = $noticias->fetch_assoc()): ?>
                <tr data-deporte="<?php echo $n['deporte_id']; ?>">
                    <td><?php echo $n['titulo']; ?></td>
                    <td>
                        <a href="php/editar_noticia.php?id=<?php echo $n['id']; ?>" class="btn-edit">Editar</a>
                        <a href="?eliminar_n=<?php echo $n['id']; ?>" class="btn-del" onclick="return confirm('¿Eliminar noticia?')">Eliminar</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <h2 id="comentarios-seccion">Comentarios Recientes</h2>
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

    <script>
    function filtrarNoticias(deporteId, boton) {
        document.querySelectorAll('.btn-filtro').forEach(btn => btn.classList.remove('active'));
        boton.classList.add('active');

        const filas = document.querySelectorAll('#tabla-noticias tbody tr');
        filas.forEach(fila => {
            const idFila = fila.getAttribute('data-deporte');
            if (deporteId === 'todas' || idFila === deporteId) {
                fila.style.display = ''; 
            } else {
                fila.style.display = 'none'; 
            }
        });
    }
    </script>
</body>
</html>