<?php
include("conexion.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $noticia_id = intval($_POST['noticia_id']);
    $texto = mysqli_real_escape_string($conn, $_POST['texto']);
    $nombre_usuario = mysqli_real_escape_string($conn, $_POST['usuario_nombre']);

    // Primero buscamos el ID del usuario basándonos en su nombre
    $resUser = $conn->query("SELECT id FROM usuarios WHERE nombre = '$nombre_usuario' LIMIT 1");
    $user = $resUser->fetch_assoc();

    if ($user && !empty($texto)) {
        $usuario_id = $user['id'];
        $sql = "INSERT INTO comentarios (noticia_id, usuario_id, texto) VALUES ($noticia_id, $usuario_id, '$texto')";
        
        if ($conn->query($sql)) {
            echo "ok";
        } else {
            echo "error";
        }
    } else {
        echo "error_sesion";
    }
}
?>