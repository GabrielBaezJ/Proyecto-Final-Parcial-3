<?php
require_once '../conexion/db.php';

// recibir datos por JSON
$request = json_decode(file_get_contents("php://input"), true);

$id_usuario = $request['id_usuario'];

//preparar my query
$consulta = "SELECT * FROM usuarios WHERE id_usuario = :id_usuario";
// ejecutar la consulta
$stmt = $conn->prepare($consulta);
$stmt->bindParam(':id_usuario', $id_usuario);
$stmt->execute();
//obtener resultado
$usuario = $stmt->fetch(PDO::FETCH_ASSOC);

// imprimir datos recibidos
echo json_encode($usuario);

?>