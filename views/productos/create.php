<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Nuevo producto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f2f4f7;}
.card{border-radius:15px;}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card shadow p-4">

<h3 class="mb-4 text-center">➕ Agregar producto</h3>

<?php if(!empty($errores)): ?>
<div class="alert alert-danger">
<ul>
<?php foreach($errores as $e): ?>
<li><?= $e ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<form method="POST" action="index.php?controller=producto&action=store">

<input class="form-control mb-3" type="text" name="nombre" placeholder="Nombre">

<textarea class="form-control mb-3" name="descripcion" placeholder="Descripción"></textarea>

<input class="form-control mb-3" type="number" step="0.01" name="precio" placeholder="Precio">

<input class="form-control mb-3" type="number" name="stock" placeholder="Stock">

<div class="text-center">
<button class="btn btn-success px-4">Guardar</button>
<a href="index.php?controller=producto&action=index" class="btn btn-secondary px-4">Volver</a>
</div>

</form>

</div>
</div>

</body>
</html>
