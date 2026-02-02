<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Editar producto</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body class="bg-light">

<div class="container mt-4">

<h2 class="mb-3">Editar producto</h2>

<form method="POST" action="index.php?controller=producto&action=update&id=<?= $prod->id ?>">

<div class="mb-3">
<label class="form-label">Nombre</label>
<input class="form-control" type="text" name="nombre" value="<?= $prod->nombre ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Descripción</label>
<textarea class="form-control" name="descripcion" required><?= $prod->descripcion ?></textarea>
</div>

<div class="mb-3">
<label class="form-label">Precio</label>
<input class="form-control" type="number" step="0.01" name="precio" value="<?= $prod->precio ?>" required>
</div>

<div class="mb-3">
<label class="form-label">Stock</label>
<input class="form-control" type="number" name="stock" value="<?= $prod->stock ?>" required>
</div>

<button class="btn btn-primary">Actualizar</button>

<a href="index.php?controller=producto&action=index" class="btn btn-secondary">
Volver
</a>

</form>

</div>

</body>
</html>
