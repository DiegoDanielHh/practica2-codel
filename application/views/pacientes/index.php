<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pacientes</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h2 style="text-align: center;">LISTA DE PACIENTES</h2>
    <a href="<?= site_url('pacientes/crear') ?>" class="btn btn-info"> + Nuevo Paciente</a>
    <br>
    <br>
    <table border="1px" class="table table-striped">
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre completo</th>
                <th>Diagnóstico</th>
                <th>Fecha de ingreso</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($pacientes as $p): ?>
                <tr>
                    <td><?=  $p['id'] ?></td>
                    <td><?=  $p['nombre_completo'] ?></td>
                    <td><?=  $p['diagnostico'] ?></td>
                    <td><?=  $p['fecha_ingreso'] ?></td>
                    <td>
                        <a href="<?= site_url('pacientes/editar/' . $p['id']) ?>" class="btn btn-warning">Editar</a>
                        <a href="<?= site_url('pacientes/eliminar/' . $p['id']) ?>" onclick="return confirm('quieres eliminar este paciente?')" class="btn btn-danger">Eliminar</a>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>

</html>