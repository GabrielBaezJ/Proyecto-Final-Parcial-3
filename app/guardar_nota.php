<?php
require_once '../conexion/db.php';

// capturar los datos del formulario
$usuario_id = $_POST['usuario_id'];
$materia_id = $_POST['materia_id'];
$n1 = $_POST['n1'];
$n2 = $_POST['n2'];
$n3 = $_POST['n3'];

$promedio = ($n1 + $n2 + $n3) / 3;

// guardar los datos en la base de datos en la tabla notas
$sql = $conn->prepare(
    "INSERT INTO notas (usuario_id, materia_id, n1, n2, n3, promedio)
     VALUES (:usuario_id, :materia_id, :n1, :n2, :n3, :promedio)"
);
$sql->bindParam(':usuario_id', $usuario_id);
$sql->bindParam(':materia_id', $materia_id);
$sql->bindParam(':n1', $n1);
$sql->bindParam(':n2', $n2);
$sql->bindParam(':n3', $n3);
$sql->bindParam(':promedio', $promedio); 
$sql->execute();

echo "Nota ingresada correctamente.";

?>