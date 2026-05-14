<?php
session_start();
include "conexion.php";

// Asegurarnos de que la respuesta sea JSON
header('Content-Type: application/json');

$correo = $_POST['correo'];
$password = hash('sha256', $_POST['password']);

// Seleccionamos nombre y rol
$sql = "SELECT nombre, rol FROM usuarios 
        WHERE correo = ? AND password = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $correo, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $_SESSION['usuario'] = $row['nombre'];
    $_SESSION['rol'] = $row['rol']; // Guardamos el rol en la sesión del servidor

    // Devolvemos ambos datos al JS
    echo json_encode([
        "status" => "success",
        "nombre" => $row['nombre'],
        "rol" => $row['rol']
    ]);
} else {
    echo json_encode(["status" => "error"]);
}
?>




