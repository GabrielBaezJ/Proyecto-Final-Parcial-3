<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_materia = $request['id_materia'];

//preparar my query
$consulta = "SELECT * FROM materias WHERE id_materia = :id_materia";
// ejecutar la consulta
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_materia', $id_materia);
$stmt->execute();
//obtener resultado
$materia = $stmt->fetch(PDO::FETCH_ASSOC);

// imprimir datos recibidos
echo json_encode($materia);

?>