<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>form</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
    <h2><?= isset($paciente) ? 'Editar' : 'Nuevo'  ?></h2>
    <?php
        $accion = isset($paciente)
            ? site_url('pacientes/actualizar/'.$paciente['id'])
            : site_url('pacientes/guardar');
    ?>

    <?=  form_open($accion) ?>
    <!-- <div>
        <label for="">Nombre</label>
        <input type="text" name="nombre" value="<?= isset($producto) ? $producto['nombre']: set_value('nombre')?>" required><br>

        <label for="">Precio</label>
        <input type="number" name="precio" value="<?= isset($producto) ? $producto['precio']: set_value('precio')?>" required><br>

        <label for="">Stock</label>
        <input type="number" name="stock" value="<?= isset($producto) ? $producto['stock']: set_value('stock','0')?>" required><br>

        <button type="submit">Guardar</button>
    </div> -->
<div class="mb-3">
    <label class="form-label">Nombre completo</label>
    <input type="text" class="form-control" name="nombre_completo" value="<?= isset($paciente) ? $paciente['nombre_completo']: set_value('nombre_completo')?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Diagnóstico</label>
    <input type="text" class="form-control" name="diagnostico" value="<?= isset($paciente) ? $paciente['diagnostico']: set_value('diagnostico')?>" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Fecha de ingreso</label>
    <input type="date" class="form-control" name="fecha_ingreso" value="<?= isset($paciente) ? $paciente['fecha_ingreso']: set_value('fecha_ingreso')?>" required>
  </div>
  <button type="submit" class="btn btn-primary">Guardar</button>

    <?= form_close() ?>
</body>
</html>