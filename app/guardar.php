<?php

// Conectar a base de datos con conexion/db.php
require_once '../conexion/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = $_POST['nombre'] ?? '';
    $email = $_POST['email'] ?? '';
    $telefono = $_POST['telefono'] ?? '';
    $edad = $_POST['edad'] ?? '';

    try {
        $sql = "INSERT INTO usuarios (nombre, email, telefono, edad) VALUES (:nombre, :email, :telefono, :edad)";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':edad', $edad);
        $stmt->execute();

        $response = [
            'success' => true,
            'message' => 'Usuario creado exitosamente'
        ];
    } catch (PDOException $e) {
        $response = [
            'success' => false,
            'error' => 'Error al guardar el usuario: ' . $e->getMessage()
        ];
    }
} else {
    $response = [
        'success' => false,
        'error' => 'Método no permitido'
    ];
}

header('Content-Type: application/json');
echo json_encode($response);
exit;
?>