<?php

//conexion a base de datos con conexion/db.php
require_once '../conexion/db.php';

// Consulta para obtener los usuarios
$sql = "SELECT * FROM usuarios";
$result = $conn->query($sql);
$result->execute();
$usuarios = $result->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Usuarios</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        /* Mejoras visuales para el modal */
        .modal-content {
            border-radius: 1rem;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.10);
        }
        .modal-header {
            border-bottom: 1px solid #e3e3e3;
        }
        .modal-footer {
            border-top: 1px solid #e3e3e3;
        }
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
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0 rounded-4">
                    <div class="card-body">
                        <h1 class="text-center mb-4 text-primary fw-bold">
                            <i class="bi bi-people"></i> Lista de Usuarios
                        </h1>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center rounded-3 overflow-hidden" id="tabla_usuario">
                                <thead class="table-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>Email</th>
                                        <th>Teléfono</th>
                                        <th>Edad</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $usuario): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($usuario['id_usuario']); ?></td>
                                            <td><?php echo htmlspecialchars($usuario['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($usuario['email']); ?></td>
                                            <td><?php echo htmlspecialchars($usuario['telefono']); ?></td>
                                            <td><?php echo htmlspecialchars($usuario['edad']); ?></td>
                                            <td>
                                                <button data-id="<?php echo $usuario['id_usuario']; ?>" class="btn btn-warning btn-sm btn-editar-usuario me-1">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </button>
                                                <button data-id="<?php echo $usuario['id_usuario']; ?>" class="btn btn-danger btn-sm btn-eliminar-usuario">
                                                    <i class="bi bi-trash"></i> Eliminar
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <a
                            href="../index.html"
                            class="btn btn-outline-primary w-100 mt-2 shadow-sm d-flex align-items-center justify-content-center"
                            style="font-weight: 500;"
                        >
                            <i class="bi bi-arrow-left-circle me-2"></i> Regresar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modalEditarUsuario" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form id="formEditarUsuario">
            <div class="modal-header bg-primary text-white rounded-top">
                <h5 class="modal-title" id="exampleModalLabel"><i class="bi bi-pencil-square"></i> Editar Usuario</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id" name="id">
                <div class="mb-3">
                    <label for="nombre" class="form-label fw-bold">Nombre</label>
                    <input
                     type="text" 
                     class="form-control" 
                     id="nombre"  
                     name="nombre"
                     required
                     placeholder="Ej. Juan Pérez"
                    >
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label fw-bold">Email</label>
                    <input
                     type="email" 
                     class="form-control" 
                     id="email" 
                     name="email"
                     required
                     placeholder="Ej. juan@email.com"
                    >
                </div>
                <div class="mb-3">
                    <label for="telefono" class="form-label fw-bold">Teléfono</label>
                    <input
                     type="text" 
                     class="form-control" 
                     id="telefono" 
                     name="telefono"
                     required
                     maxlength="10"
                     pattern="\d{10}"
                     placeholder="Ej. 5551234567"
                    >
                    <div class="form-text">Debe contener exactamente 10 números.</div>
                </div>
                <div class="mb-3">
                    <label for="edad" class="form-label fw-bold">Edad</label>
                    <input
                     type="number" 
                     class="form-control" 
                     id="edad" 
                     name="edad"
                     required
                     min="1"
                     max="120"
                     placeholder="Ej. 25"
                    >
                </div>
            </div>
            <div class="modal-footer bg-light rounded-bottom">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" id="btn-actualizar-usuario" class="btn btn-primary">Actualizar</button>
            </div>
        </form>
        </div>
    </div>
    </div>
    <script src="../public/lib/bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/localization/messages_es.js"></script>
    <script>
        const modalEditarUsuario = new bootstrap.Modal(
            document.getElementById('modalEditarUsuario'), {
            keyboard: false
        });

        var tablaUsuarios = document.getElementById('tabla_usuario');
        tablaUsuarios.addEventListener('click', function(event){
            // Editar
            if(event.target.closest('.btn-editar-usuario')){
                var btn = event.target.closest('.btn-editar-usuario');
                var id = btn.dataset.id;
                fetch('buscarUsuarioPorId.php', {
                    method:'POST',
                    headers:{
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id_usuario: id })
                }).then(function(response) {
                    return response.json();
                }).then(function(request){
                    modalEditarUsuario.show();
                    if (typeof request === 'object' && request !== null) {
                        document.getElementById('id').value = request.id_usuario ?? '';
                        document.getElementById('nombre').value = request.nombre ?? '';
                        document.getElementById('email').value = request.email ?? '';
                        document.getElementById('telefono').value = request.telefono ?? '';
                        document.getElementById('edad').value = request.edad ?? '';
                    } else {
                        document.getElementById('id').value = '';
                        document.getElementById('nombre').value = '';
                        document.getElementById('email').value = '';
                        document.getElementById('telefono').value = '';
                        document.getElementById('edad').value = '';
                    }
                });
            }
            // Eliminar
            if(event.target.closest('.btn-eliminar-usuario')){
                var btn = event.target.closest('.btn-eliminar-usuario');
                var id = btn.dataset.id;
                var nombreUsuario = btn.closest('tr').querySelector('td:nth-child(2)').textContent;
                Swal.fire({
                    title: `¿Seguro que deseas eliminar el usuario "${nombreUsuario}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if(result.isConfirmed){
                        fetch('eliminar.php', {
                            method:'POST',
                            headers:{
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ id_usuario: id })
                        }).then(function(response) {
                            return response.json();
                        }).then(function(request){
                            Swal.fire({
                                icon: request.error ? 'error' : 'success',
                                title: request.error ? 'Error' : 'Eliminado',
                                text: request.error || `Usuario "${nombreUsuario}" eliminado correctamente`,
                                timer: 2000,
                                showConfirmButton: false
                            });
                            setTimeout(() => location.reload(), 1200);
                        });
                    }
                });
            }
        });

        // Validación del modal con jQuery Validate
        $(document).ready(function() {
            $("#formEditarUsuario").validate({
                errorClass: "error",
                rules: {
                    nombre: { required: true },
                    email: { required: true, email: true },
                    telefono: {
                        required: true,
                        digits: true,
                        minlength: 10,
                        maxlength: 10
                    },
                    edad: { required: true, number: true, min: 1, max: 120 }
                },
                messages: {
                    telefono: {
                        required: "El teléfono es obligatorio",
                        digits: "Solo números",
                        minlength: "Debe contener exactamente 10 dígitos",
                        maxlength: "Debe contener exactamente 10 dígitos"
                    }
                },
                submitHandler: function(form) {
                    let id_usuario = $("#id").val();
                    let nombre = $("#nombre").val();
                    let email = $("#email").val();
                    let telefono = $("#telefono").val();
                    let edad = $("#edad").val();

                    Swal.fire({
                        title: '¿Estás seguro de querer actualizar al usuario?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, actualizar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if(result.isConfirmed){
                            fetch('actualizarUsuario.php', {
                                method:'POST',
                                headers:{
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ 
                                    id_usuario: id_usuario,
                                    nombre: nombre,
                                    email: email,
                                    telefono: telefono,
                                    edad: edad
                                })
                            }).then(function(response) {
                                return response.json();
                            }).then(function(request){
                                modalEditarUsuario.hide();
                                Swal.fire({
                                    icon: request.error ? 'error' : 'success',
                                    title: request.error ? 'Error' : 'Actualizado',
                                    text: request.error || `Usuario "${nombre}" actualizado correctamente`,
                                    timer: 2000,
                                    showConfirmButton: false
                                });
                                setTimeout(() => location.reload(), 1200);
                            });
                        }
                    });
                }
            });
        });
    </script>
</body>
</html>