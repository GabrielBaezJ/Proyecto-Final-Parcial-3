<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_materia = $request['id_materia'];
$nombre = $request['nombre'];
$nrc = $request['nrc'];

$consulta = "UPDATE materias SET nombre = :nombre, nrc = :nrc WHERE id_materia = :id_materia";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_materia', $id_materia);
$stmt->bindParam(':nombre', $nombre);
$stmt->bindParam(':nrc', $nrc);
$stmt->execute();

echo json_encode(['message' => 'Materia actualizada correctamente']);
?>