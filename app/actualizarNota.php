<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_nota = $request['id_nota'];
$usuario_id = $request['usuario_id'];
$materia_id = $request['materia_id'];
$n1 = $request['n1'];
$n2 = $request['n2'];
$n3 = $request['n3'];
$promedio = $request['promedio'];

$consulta = "UPDATE notas SET usuario_id = :usuario_id, materia_id = :materia_id, n1 = :n1, n2 = :n2, n3 = :n3, promedio = :promedio WHERE id_nota = :id_nota";
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_nota', $id_nota);
$stmt->bindParam(':usuario_id', $usuario_id);
$stmt->bindParam(':materia_id', $materia_id);
$stmt->bindParam(':n1', $n1);
$stmt->bindParam(':n2', $n2);
$stmt->bindParam(':n3', $n3);
$stmt->bindParam(':promedio', $promedio);
$stmt->execute();

echo json_encode(['message' => 'Nota actualizada correctamente']);
?>