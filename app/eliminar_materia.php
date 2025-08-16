<?php
require_once '../conexion/db.php';

// Recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

if (!isset($request['id_materia'])) {
    echo json_encode(["error" => "ID no proporcionado"]);
    exit;
}

$id_materia = $request['id_materia'];

$consulta = "DELETE FROM materias WHERE id_materia = :id_materia";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_materia', $id_materia);

if ($stmt->execute()) {
    echo json_encode(["message" => "Materia eliminada correctamente"]);
} else {
    echo json_encode(["error" => "No se pudo eliminar la materia"]);
}
?>