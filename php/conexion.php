<?php
$conn = new mysqli("localhost", "root", "", "multisport");
if ($conn->connect_error) {
  die("Error de conexión");
}
?>