<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Eliminar</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body{background:#f2f4f7;}
.card{border-radius:15px;}
</style>

</head>
<body>

<div class="container mt-5">

<div class="card shadow p-4 text-center">

<h4 class="mb-3">Eliminar producto</h4>

<p>Vas a borrar:</p>

<h5 class="text-danger"><?= $prod->nombre ?></h5>

<div class="mt-4">
<a class="btn btn-danger px-4"
href="index.php?controller=producto&action=destroy&id=<?= $prod->id ?>">
Eliminar
</a>

<a class="btn btn-secondary px-4"
href="index.php?controller=producto&action=index">
Cancelar
</a>
</div>

</div>
</div>

</body>
</html>
