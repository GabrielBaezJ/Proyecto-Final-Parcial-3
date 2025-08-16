<?php
require_once '../conexion/db.php';

// Recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

if (!isset($request['id_nota'])) {
    echo json_encode(["error" => "ID no proporcionado"]);
    exit;
}

$id_nota = $request['id_nota'];

$consulta = "DELETE FROM notas WHERE id_nota = :id_nota";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_nota', $id_nota);

if ($stmt->execute()) {
    echo json_encode(["message" => "Nota eliminada correctamente"]);
} else {
    echo json_encode(["error" => "No se pudo eliminar la nota"]);
}
?>