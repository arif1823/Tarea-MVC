<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Productos</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{
    background:#f2f4f7;
}
.card{
    border-radius:15px;
}
.btn{
    border-radius:20px;
}
</style>

</head>
<body>

<nav class="navbar navbar-dark bg-primary mb-4">
<div class="container">
<span class="navbar-brand">📦 Gestión de Productos</span>
</div>
</nav>

<div class="container">

<div class="card shadow p-4">

<div class="d-flex justify-content-between align-items-center mb-3">
<h3 class="mb-0">Listado</h3>

<a href="index.php?controller=producto&action=create" 
class="btn btn-success">
➕ Agregar
</a>
</div>

<table class="table align-middle">

<thead class="text-secondary">
<tr>
<th>#</th>
<th>Producto</th>
<th>Precio</th>
<th>Stock</th>
<th></th>
</tr>
</thead>

<tbody>

<?php while($p = $productos->fetch_object()): ?>

<tr>
<td><?= $p->id ?></td>
<td>
<strong><?= $p->nombre ?></strong><br>
<small class="text-muted"><?= $p->descripcion ?></small>
</td>
<td>$<?= number_format($p->precio,2) ?></td>
<td>
<span class="badge bg-info"><?= $p->stock ?></span>
</td>
<td>

<a href="index.php?controller=producto&action=edit&id=<?= $p->id ?>"
class="btn btn-sm btn-outline-primary">
Editar
</a>

<a href="index.php?controller=producto&action=delete&id=<?= $p->id ?>"
class="btn btn-sm btn-outline-danger">
Eliminar
</a>

</td>
</tr>

<?php endwhile; ?>

</tbody>
</table>

</div>
</div>

</body>
</html>
