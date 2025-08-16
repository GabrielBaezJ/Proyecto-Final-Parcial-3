<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_nota = $request['id_nota'];

//preparar my query
$consulta = "SELECT * FROM notas WHERE id_nota = :id_nota";
// ejecutar la consulta
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_nota', $id_nota);
$stmt->execute();
//obtener resultado
$nota = $stmt->fetch(PDO::FETCH_ASSOC);

// imprimir datos recibidos
echo json_encode($nota);

?>