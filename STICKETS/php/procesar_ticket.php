<?php
$servidor = "localhost";
$usuario = "root";
$password = "";
$basededatos = "ticketsbd";

$conexion = new mysqli($servidor, $usuario, $password, $basededatos);
$conexion->set_charset("utf8mb4");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);

} else {

$nombre = $_POST['nombre'];
$apellido = $_POST['apellido'];
$correo = $_POST['correo'];
$categoria = $_POST['categoria'];
$descripcion = $_POST['descripcion'];

$sql = "INSERT INTO ticket (nombre, apellido, correo, categoria, descripcion) Values ('$nombre', '$apellido', '$correo', '$categoria', '$descripcion')";

$conexion->query($sql);
$ultimo_id = $conexion->insert_id;

require 'confirmacion.php';
exit();
}








?>