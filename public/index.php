<?php

if(!isset($_GET['controller'])){
    require_once "../controllers/ProductoController.php";
    $controller = new ProductoController();
    $controller->index();
    exit();
}

$controllerName = $_GET['controller']."Controller";
$action = $_GET['action'];

require_once "../controllers/".$controllerName.".php";

$controller = new $controllerName();
$controller->$action();
