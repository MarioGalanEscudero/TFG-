<?php
session_start();
include "conexion.php";

$correo = $_POST['correo'];
$password = hash('sha256', $_POST['password']);

$sql = "SELECT nombre FROM usuarios 
        WHERE correo = ? AND password = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $correo, $password);
$stmt->execute();

$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
  $_SESSION['usuario'] = $row['nombre'];
  echo $row['nombre'];
} else {
  echo "error";
}




