<?php

// conexion a base de datos con conexion/db.php
require_once '../conexion/db.php';
// consultar los usuarios de la base de datos
$sql = "SELECT * FROM usuarios";
$stmt = $conn->prepare($sql);
$stmt->execute();
$usuarios = $stmt->fetchAll(PDO::FETCH_ASSOC);

// consultar las materias de la base de datos
$sqlMaterias = "SELECT * FROM materias";
$stmtMaterias = $conn->prepare($sqlMaterias);
$stmtMaterias->execute();
$materias = $stmtMaterias->fetchAll(PDO::FETCH_ASSOC);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingresar Notas</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/toastify-js/src/toastify.min.css">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 1rem; }
        /* Estilo para inputs con error de validación */
        input.error, select.error {
            border-color: #dc3545 !important;
            background-color: #f8d7da !important;
        }
        label.error {
            color: #dc3545;
            font-size: 0.9em;
            margin-top: 0.25rem;
        }
    </style>
</head>
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg" style="width: 100%; max-width: 600px;">
            <div class="card-body">
                <h2 class="card-title text-center mb-4 text-primary">
                    <i class="bi bi-journal-plus"></i> Ingresar Notas
                </h2>
                <form id="formGuardarNotas">
                    <div class="mb-3">
                        <label for="usuario" class="form-label">
                            Seleccionar Usuario
                        </label>
                        <select name="usuario_id" id="usuario" class="form-select" required>
                            <option value="">--Seleccione usuario--</option>
                            <?php foreach ($usuarios as $user): ?>
                                <option value="<?php echo $user['id_usuario']; ?>">
                                    <?php echo $user['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="materia" class="form-label">
                            Seleccionar Materia
                        </label>
                        <select name="materia_id" id="materia" class="form-select" required>
                            <option value="">--Seleccione materia--</option>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?php echo $materia['id_materia']; ?>">
                                    <?php echo $materia['nombre']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="row">
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota1" class="form-label">Nota Parcial 1</label>
                                <input type="number" step="0.01" name="n1" id="nota1" class="form-control" required min="0.1" max="20">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota2" class="form-label">Nota Parcial 2</label>
                                <input type="number" step="0.01" name="n2" id="nota2" class="form-control" required min="0.1" max="20">
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="mb-3">
                                <label for="nota3" class="form-label">Nota Parcial 3</label>
                                <input type="number" step="0.01" name="n3" id="nota3" class="form-control" required min="0.1" max="20">
                            </div>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Enviar Notas
                    </button>
                    <a
                        href="../index.html"
                        class="btn btn-outline-primary w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="font-weight: 500;"
                    >
                        <i class="bi bi-arrow-left-circle me-2"></i> Regresar
                    </a>
                </form>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_es.js"></script>
    <script src="../public/lib/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        $(document).ready(function() {
            $("#formGuardarNotas").validate({
                errorClass: "error", // clase para los inputs con error
                submitHandler: function(form) {
                    const formData = new FormData(form);
                    fetch('guardar_nota.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.text())
                    .then(request => {
                        Toastify({
                            text: request,
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
                        }).showToast();
                        form.reset();
                        setTimeout(() => {
                            window.location.reload();
                        }, 2000);
                    })
                    .catch(() => {
                        Toastify({
                            text: "Error al conectar con el servidor",
                            duration: 3000,
                            gravity: "top",
                            position: "right",
                            style: { background: "linear-gradient(to right, #ff5f6d, #ffc371)" }
                        }).showToast();
                    });
                }
            });
        });
    </script>
</body>
</html>