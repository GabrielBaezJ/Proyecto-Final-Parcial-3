<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_es.js"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/toastify-js/src/toastify.min.css">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 1rem; }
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
                    <i class="bi bi-person-plus"></i> Crear Usuario
                </h2>
                <form id="crearUsuarioForm">
                    <div class="mb-3">
                        <label for="nombre" class="form-label">Nombre</label>
                        <input type="text" class="form-control" id="nombre" name="nombre" required placeholder="Ej. Juan Pérez">
                    </div>
                    <div class="mb-3">
                        <label for="email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="email" name="email" required placeholder="Ej. juan@email.com">
                    </div>
                    <div class="mb-3">
                        <label for="telefono" class="form-label">Teléfono</label>
                        <input type="tel" class="form-control" id="telefono" name="telefono" required 
                            placeholder="Ej. 5551234567" maxlength="10" pattern="\d{10}">
                        <div class="form-text">Debe contener exactamente 10 números.</div>
                    </div>
                    <div class="mb-3">
                        <label for="edad" class="form-label">Edad</label>
                        <input type="number" class="form-control" id="edad" name="edad" required min="1" max="120" placeholder="Ej. 25">
                    </div>
                    <button type="submit" class="btn btn-success w-100">
                        <i class="bi bi-check-circle"></i> Crear Usuario
                    </button>
                    <a
                        href="../index.html"
                        class="btn btn-outline-primary w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center"
                        style="font-weight: 500;"
                    >
                        <i class="bi bi-arrow-left-circle me-2"></i> Regresar
                    </a>
                </form>
                <!-- Tabla de usuarios ingresados -->
                <hr class="my-4">
                <h4 class="text-center mb-3 text-secondary"><i class="bi bi-people"></i> Usuarios Ingresados</h4>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle text-center">
                        <thead class="table-light">
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Teléfono</th>
                                <th>Edad</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            require_once '../conexion/db.php';
                            $sql = "SELECT * FROM usuarios";
                            $result = $conn->query($sql);
                            $usuarios = $result->fetchAll(PDO::FETCH_ASSOC);
                            foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($usuario['id_usuario']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['telefono']); ?></td>
                                    <td><?php echo htmlspecialchars($usuario['edad']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <script src="../public/lib/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        $(document).ready(function() {
            $("#crearUsuarioForm").validate({
                errorClass: "error", // Aplica la clase error a los inputs
                submitHandler: function(form) {
                    const formData = new FormData(form);
                    fetch('guardar.php', {
                        method: 'POST',
                        body: formData
                    })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            Toastify({
                                text: "Usuario creado exitosamente",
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
                            Toastify({
                                text: data.error || "Error al crear el usuario",
                                duration: 3000,
                                gravity: "top",
                                position: "right",
                                style: { background: "linear-gradient(to right, #ff5f6d, #ffc371)" }
                            }).showToast();
                        }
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