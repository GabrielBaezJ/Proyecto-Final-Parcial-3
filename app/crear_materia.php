<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Materia</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_es.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/toastify-js/src/toastify.min.css">
    <style>
        body { background: #f8f9fa; }
        /* Inputs y selects con error en rojo */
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
        <div class="card shadow-lg" style="width: 100%; max-width: 700px;">
            <div class="card-body">
                <h2 class="card-title text-center mb-4 text-primary">
                    <i class="bi bi-journal-plus"></i> Crear Materia
                </h2>
                <form id="crearMateriaForm">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre de la materia</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej. Matemáticas">
                    </div>
                    <div class="mb-3">
                        <label for="nrc" class="form-label">NRC</label>
                        <input type="text" class="form-control" id="nrc" name="nrc" required maxlength="10" placeholder="Ej. NRC123456">
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Crear Materia
                    </button>
                    <a
                        href="../index.html"
                        class="btn btn-outline-primary w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="font-weight: 500;"
                    >
                        <i class="bi bi-arrow-left-circle me-2"></i> Regresar
                    </a>
                </form>
                <!-- Tabla de materias ingresadas -->
                <hr class="my-4">
                <h4 class="text-center mb-3 text-secondary"><i class="bi bi-journal-text"></i> Materias Ingresadas</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>NRC</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once '../conexion/db.php';
                            $sql = "SELECT * FROM materias";
                            $result = $conn->query($sql);
                            $materias = $result->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($materias as $materia): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($materia['id_materia']); ?></td>
                                    <td><?php echo htmlspecialchars($materia['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($materia['nrc']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../public/lib/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        $(document).ready(function() {
            $("#crearMateriaForm").validate({
                errorClass: "error", // Aplica la clase error a los inputs
                submitHandler: function(form) {
                    const formData = new FormData(form);
                    const nombreMateria = $('#nombre').val();
                    fetch('guardar_materia.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Swal.fire({
                                icon: 'success',
                                title: 'Materia creada',
                                text: `Materia "${nombreMateria}" creada exitosamente`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            Toastify({
                                text: `Materia "${nombreMateria}" creada exitosamente`,
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: { background: "linear-gradient(to right, #00b09b, #96c93d)" }
                            }).showToast();
                            form.reset();
                            setTimeout(() => {
                                window.location.reload();
                            }, 2000);
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: data.error || "Error al crear la materia",
                                timer: 2000,
                                showConfirmButton: false
                            });
                            Toastify({
                                text: data.error || "Error al crear la materia",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: { background: "linear-gradient(to right, #ff5f6d, #ffc371)" }
                            }).showToast();
                        }
                    })
                    .catch(() => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Error',
                            text: "Error al conectar con el servidor",
                            timer: 2000,
                            showConfirmButton: false
                        });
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
