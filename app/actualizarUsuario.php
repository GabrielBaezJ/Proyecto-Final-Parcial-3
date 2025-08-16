<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_usuario = $request['id_usuario'];
$nombre = $request['nombre'];
$email = $request['email'];
$telefono = $request['telefono'];
$edad = $request['edad'];

$consulta = "UPDATE usuarios SET nombre = :nombre, email = :email, telefono = :telefono, edad = :edad WHERE id_usuario = :id_usuario";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_usuario', $id_usuario);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':email', $email);
$stmt->bindParam(':telefono', $telefono);
$stmt->bindParam(':edad', $edad);
$stmt->execute();

echo json_encode(['message' => 'Usuario actualizado correctamente']);
?>