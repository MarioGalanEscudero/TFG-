<?php
include("conexion.php");

error_reporting(E_ALL);
ini_set('display_errors', 1);

$sql = "";

if (isset($_GET['competicion'])) {
    $id = intval($_GET['competicion']);
    $sql = "SELECT n.*, c.nombre AS competicion
            FROM noticias n
            JOIN competiciones c ON n.competicion_id = c.id
            WHERE n.competicion_id = $id
            ORDER BY n.fecha DESC";
}
elseif (isset($_GET['deporte'])) {
    $id = intval($_GET['deporte']);
    $sql = "SELECT n.*, c.nombre AS competicion
            FROM noticias n
            JOIN competiciones c ON n.competicion_id = c.id
            JOIN deportes d ON c.deporte_id = d.id
            WHERE d.id = $id
            ORDER BY n.fecha DESC
            LIMIT 8";
}
else {
    $sql = "SELECT n.*, c.nombre AS competicion
            FROM noticias n
            JOIN competiciones c ON n.competicion_id = c.id
            ORDER BY n.fecha DESC
            LIMIT 10";
}

$result = mysqli_query($conn, $sql);

// Si falla la consulta mostrar el error
if (!$result) {
    die("Error en la consulta SQL: " . mysqli_error($conn));
}

$noticias = [];
while ($row = mysqli_fetch_assoc($result)) {
    $noticias[] = $row;
}

echo json_encode($noticias);
?>


