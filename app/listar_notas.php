<?php 

// conexion a base de datos con conexion/db.php
require_once '../conexion/db.php';

// Consulta para obtener las notas con nombres de usuario y materia
$sql = "SELECT 
            n.id_nota,
            u.nombre AS nombre_usuario, 
            m.nombre AS nombre_materia, 
            n.n1, n.n2, n.n3, n.promedio,
            n.usuario_id, n.materia_id
        FROM notas n
        INNER JOIN usuarios u ON n.usuario_id = u.id_usuario
        INNER JOIN materias m ON n.materia_id = m.id_materia";
$stmt = $conn->prepare($sql);
$stmt->execute();
$notas = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Obtener usuarios y materias para los selects del modal
$usuarios = $conn->query("SELECT id_usuario, nombre FROM usuarios")->fetchAll(PDO::FETCH_ASSOC);
$materias = $conn->query("SELECT id_materia, nombre FROM materias")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Notas</title>
    <link href="../public/lib/bootstrap-5.0.2-dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" type="text/css" href="https://unpkg.com/toastify-js/src/toastify.min.css">
    <style>
        body { background: #f8f9fa; }
        .card { border-radius: 1rem; }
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
<body class="bg-light">
    <div class="container d-flex justify-content-center align-items-center" style="min-height: 100vh;">
        <div class="card shadow-lg w-100" style="max-width: 1100px;">
            <div class="card-body">
                <h2 class="card-title text-center mb-4 text-primary fw-bold">
                    <i class="bi bi-list-ol"></i> Lista de Notas
                </h2>
                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle text-center rounded-3 overflow-hidden" id="tabla_nota">
                        <thead class="table-primary">
                            <tr>
                                <th>Usuario</th>
                                <th>Asignatura</th>
                                <th>N1</th>
                                <th>N2</th>
                                <th>N3</th>
                                <th>Promedio</th>
                                <th>Estado</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($notas as $nota): ?>
                                <tr>
                                    <td><?php echo $nota['nombre_usuario']; ?></td>
                                    <td><?php echo $nota['nombre_materia']; ?></td>
                                    <td><?php echo $nota['n1']; ?></td>
                                    <td><?php echo $nota['n2']; ?></td>
                                    <td><?php echo $nota['n3']; ?></td>
                                    <td><?php echo $nota['promedio']; ?></td>
                                    <td>
                                        <?php if ($nota['promedio'] >= 14): ?>
                                            <span class="badge bg-success">Aprobado</span>
                                        <?php else: ?>
                                            <span class="badge bg-danger">Reprobado</span>
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <button 
                                            data-id="<?php echo $nota['id_nota']; ?>" 
                                            data-usuario="<?php echo $nota['usuario_id']; ?>"
                                            data-materia="<?php echo $nota['materia_id']; ?>"
                                            data-n1="<?php echo $nota['n1']; ?>"
                                            data-n2="<?php echo $nota['n2']; ?>"
                                            data-n3="<?php echo $nota['n3']; ?>"
                                            class="btn btn-warning btn-sm btn-editar-nota me-1">
                                            <i class="bi bi-pencil-square"></i> Editar
                                        </button>
                                        <button data-id="<?php echo $nota['id_nota']; ?>" class="btn btn-danger btn-sm btn-eliminar-nota">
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
    <!-- Modal Editar Nota -->
    <div class="modal fade" id="modalEditarNota" tabindex="-1" aria-labelledby="modalEditarNotaLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
            <form id="formEditarNota">
                <div class="modal-header bg-primary text-white rounded-top">
                    <h5 class="modal-title" id="modalEditarNotaLabel"><i class="bi bi-pencil-square"></i> Editar Nota</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" id="modal-id-nota" name="id_nota">
                    <div class="mb-3">
                        <label for="modal-usuario" class="form-label fw-bold">Usuario</label>
                        <select id="modal-usuario" name="usuario_id" class="form-select" required>
                            <option value="">--Seleccione usuario--</option>
                            <?php foreach ($usuarios as $user): ?>
                                <option value="<?php echo $user['id_usuario']; ?>"><?php echo htmlspecialchars($user['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modal-materia" class="form-label fw-bold">Materia</label>
                        <select id="modal-materia" name="materia_id" class="form-select" required>
                            <option value="">--Seleccione materia--</option>
                            <?php foreach ($materias as $materia): ?>
                                <option value="<?php echo $materia['id_materia']; ?>"><?php echo htmlspecialchars($materia['nombre']); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="modal-n1" class="form-label fw-bold">Nota 1</label>
                        <input type="number" step="0.01" min="0.1" max="20" class="form-control" id="modal-n1" name="n1" required placeholder="Ej. 15.5">
                    </div>
                    <div class="mb-3">
                        <label for="modal-n2" class="form-label fw-bold">Nota 2</label>
                        <input type="number" step="0.01" min="0.1" max="20" class="form-control" id="modal-n2" name="n2" required placeholder="Ej. 18.0">
                    </div>
                    <div class="mb-3">
                        <label for="modal-n3" class="form-label fw-bold">Nota 3</label>
                        <input type="number" step="0.01" min="0.1" max="20" class="form-control" id="modal-n3" name="n3" required placeholder="Ej. 12.0">
                    </div>
                </div>
                <div class="modal-footer bg-light rounded-bottom">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="submit" id="btn-actualizar-nota" class="btn btn-primary">Actualizar</button>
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
        const modalEditarNota = new bootstrap.Modal(document.getElementById('modalEditarNota'), { keyboard: false });

        document.getElementById('tabla_nota').addEventListener('click', function(event){
            // Editar
            if(event.target.closest('.btn-editar-nota')){
                var btn = event.target.closest('.btn-editar-nota');
                var id = btn.dataset.id;
                var usuario = btn.dataset.usuario;
                var materia = btn.dataset.materia;
                var n1 = btn.dataset.n1;
                var n2 = btn.dataset.n2;
                var n3 = btn.dataset.n3;
                // Elimina el Swal aquí, solo muestra el modal directamente
                document.getElementById('modal-id-nota').value = id;
                document.getElementById('modal-usuario').value = usuario;
                document.getElementById('modal-materia').value = materia;
                document.getElementById('modal-n1').value = n1;
                document.getElementById('modal-n2').value = n2;
                document.getElementById('modal-n3').value = n3;
                modalEditarNota.show();
            }
            // Eliminar
            if(event.target.closest('.btn-eliminar-nota')){
                var btn = event.target.closest('.btn-eliminar-nota');
                var id = btn.dataset.id;
                Swal.fire({
                    title: `¿Seguro que deseas eliminar esta nota?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Sí, eliminar',
                    cancelButtonText: 'Cancelar'
                }).then((result) => {
                    if(result.isConfirmed){
                        fetch('eliminar_nota.php', {
                            method:'POST',
                            headers:{
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ id_nota: id })
                        }).then(function(response) {
                            return response.json();
                        }).then(function(request){
                            Swal.fire({
                                icon: request.error ? 'error' : 'success',
                                title: request.error ? 'Error' : 'Eliminado',
                                text: request.error || `Nota eliminada correctamente`,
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
            $("#formEditarNota").validate({
                errorClass: "error",
                rules: {
                    usuario_id: { required: true },
                    materia_id: { required: true },
                    n1: { required: true, number: true, min: 0.1, max: 20 },
                    n2: { required: true, number: true, min: 0.1, max: 20 },
                    n3: { required: true, number: true, min: 0.1, max: 20 }
                },
                messages: {
                    usuario_id: { required: "Seleccione un usuario" },
                    materia_id: { required: "Seleccione una materia" },
                    n1: {
                        required: "Ingrese la nota 1",
                        number: "Debe ser un número",
                        min: "Mínimo 0.1",
                        max: "Máximo 20"
                    },
                    n2: {
                        required: "Ingrese la nota 2",
                        number: "Debe ser un número",
                        min: "Mínimo 0.1",
                        max: "Máximo 20"
                    },
                    n3: {
                        required: "Ingrese la nota 3",
                        number: "Debe ser un número",
                        min: "Mínimo 0.1",
                        max: "Máximo 20"
                    }
                },
                submitHandler: function(form) {
                    let id_nota = $("#modal-id-nota").val();
                    let usuario_id = $("#modal-usuario").val();
                    let materia_id = $("#modal-materia").val();
                    let n1 = parseFloat($("#modal-n1").val());
                    let n2 = parseFloat($("#modal-n2").val());
                    let n3 = parseFloat($("#modal-n3").val());
                    let promedio = ((n1 + n2 + n3) / 3).toFixed(2);

                    Swal.fire({
                        title: '¿Estás seguro de querer actualizar la nota?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sí, actualizar',
                        cancelButtonText: 'Cancelar'
                    }).then((result) => {
                        if(result.isConfirmed){
                            fetch('actualizarNota.php', {
                                method:'POST',
                                headers:{
                                    'Content-Type': 'application/json'
                                },
                                body: JSON.stringify({ 
                                    id_nota: id_nota,
                                    usuario_id: usuario_id,
                                    materia_id: materia_id,
                                    n1: n1,
                                    n2: n2,
                                    n3: n3,
                                    promedio: promedio
                                })
                            }).then(function(response) {
                                return response.json();
                            }).then(function(request){
                                modalEditarNota.hide();
                                Swal.fire({
                                    icon: request.error ? 'error' : 'success',
                                    title: request.error ? 'Error' : 'Actualizado',
                                    text: request.error || `Nota actualizada correctamente`,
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