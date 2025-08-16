<?php

//conexion a base de datos con conexion/db.php
require_once '../conexion/db.php';

// Consulta para obtener las materias
$sql = "SELECT * FROM materias";
$result = $conn->query($sql);
$materias = $result->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Materias</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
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
                            <i class="bi bi-journal-text"></i> Lista de Materias
                        </h1>
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover align-middle text-center rounded-3 overflow-hidden" id="tabla_materia">
                                <thead class="table-primary">
                                    <tr>
                                        <th>ID</th>
                                        <th>Nombre</th>
                                        <th>NRC</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($materias as $materia): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($materia['id_materia']); ?></td>
                                            <td><?php echo htmlspecialchars($materia['nombre']); ?></td>
                                            <td><?php echo htmlspecialchars($materia['nrc']); ?></td>
                                            <td>
                                                <button data-id="<?php echo $materia['id_materia']; ?>" class="btn btn-warning btn-sm btn-editar-materia me-1">
                                                    <i class="bi bi-pencil-square"></i> Editar
                                                </button>
                                                <button data-id="<?php echo $materia['id_materia']; ?>" class="btn btn-danger btn-sm btn-eliminar-materia">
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
    <div class="modal fade" id="modalEditarMateria" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <form id="formEditarMateria">
            <div class="modal-header bg-primary text-white rounded-top">
                <h5 class="modal-title" id="exampleModalLabel"><i class="bi bi-pencil-square"></i> Editar Materia</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="id_materia" name="id_materia">
                <div class="mb-3">
                    <label for="nombre" class="form-label fw-bold">Nombre</label>
                    <input
                     type="text" 
                     class="form-control" 
                     id="nombre"  
                     name="nombre"
                     required
                     placeholder="Ej. Matemáticas"
                    >
                </div>
                <div class="mb-3">
                    <label for="nrc" class="form-label fw-bold">NRC</label>
                    <input
                     type="text" 
                     class="form-control" 
                     id="nrc" 
                     name="nrc"
                     required
                     maxlength="10"
                     placeholder="Ej. NRC123456"
                    >
                </div>
            </div>
            <div class="modal-footer bg-light rounded-bottom">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" id="btn-actualizar-materia" class="btn btn-primary">Actualizar</button>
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
        const modalEditarMateria = new bootstrap.Modal(
            document.getElementById('modalEditarMateria'), {
            keyboard: false
        });

        var tablaMaterias = document.getElementById('tabla_materia');
        tablaMaterias.addEventListener('click', function(event){
            // Editar
            if(event.target.closest('.btn-editar-materia')){
                var btn = event.target.closest('.btn-editar-materia');
                var id = btn.dataset.id;
                fetch('buscarMateriaPorId.php', {
                    method:'POST',
                    headers:{
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id_materia: id })
                }).then(function(response) {
                    return response.json();
                }).then(function(request){
                    modalEditarMateria.show();
                    if (typeof request === 'object' && request !== null) {
                        document.getElementById('id_materia').value = request.id_materia ?? '';
                        document.getElementById('nombre').value = request.nombre ?? '';
                        document.getElementById('nrc').value = request.nrc ?? '';
                    } else {
                        document.getElementById('id_materia').value = '';
                        document.getElementById('nombre').value = '';
                        document.getElementById('nrc').value = '';
                    }
                });
            }
            // Eliminar
            if(event.target.closest('.btn-eliminar-materia')){
                var btn = event.target.closest('.btn-eliminar-materia');
                var id = btn.dataset.id;
                var nombreMateria = btn.closest('tr').querySelector('td:nth-child(2)').textContent;
                Swal.fire({
                    title: `¿Seguro que deseas eliminar la materia "${nombreMateria}"?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if(result.isConfirmed){
                        fetch('eliminar_materia.php', {
                            method:'POST',
                            headers:{
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ id_materia: id })
                        }).then(function(response) {
                            return response.json();
                        }).then(function(request){
                            Swal.fire({
                                icon: request.error ? 'error' : 'success',
                                title: request.error ? 'Error' : 'Eliminado',
                                text: request.error || `Materia "${nombreMateria}" eliminada correctamente`,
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
            $("#formEditarMateria").validate({
                errorClass: "error",
                rules: {
                    nombre: { required: true },
                    nrc: { required: true, maxlength: 10 }
                },
                messages: {
                    nombre: { required: "El nombre es obligatorio" },
                    nrc: {
                        required: "El NRC es obligatorio",
                        maxlength: "Máximo 10 caracteres"
                    }
                },
                submitHandler: function(form) {
                    let id_materia = $("#id_materia").val();
                    let nombre = $("#nombre").val();
                    let nrc = $("#nrc").val();

                    Swal.fire({
                        title: '¿Estás seguro de querer actualizar la materia?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, actualizar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if(result.isConfirmed){
                            fetch('actualizarMateria.php', {
                                method:'POST',
                                headers:{
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ 
                                    id_materia: id_materia,
                                    nombre: nombre,
                                    nrc: nrc
                                })
                            }).then(function(response) {
                                return response.json();
                            }).then(function(request){
                                modalEditarMateria.hide();
                                Swal.fire({
                                    icon: request.error ? 'error' : 'success',
                                    title: request.error ? 'Error' : 'Actualizado',
                                    text: request.error || `Materia "${nombre}" actualizada correctamente`,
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