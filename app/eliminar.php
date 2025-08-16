<?php
require_once '../conexion/db.php';

// Recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

if (!isset($request['id_usuario'])) {
    echo json_encode(["error" => "ID no proporcionado"]);
    exit;
}

$id = $request['id_usuario'];

$consulta = "DELETE FROM usuarios WHERE id_usuario = :id";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id', $id);

if ($stmt->execute()) {
    echo json_encode(["message" => "Usuario eliminado correctamente"]);
} else {
    echo json_encode(["error" => "No se pudo eliminar el usuario"]);
}
?>