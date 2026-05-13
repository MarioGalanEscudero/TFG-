<?php
include "conexion.php";

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$password = hash('sha256', $_POST['password']);

$sql = "INSERT INTO usuarios (nombre, correo, password)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("sss", $nombre, $correo, $password);

if ($stmt->execute()) {
  echo "ok";
} else {
  echo "error";
}


