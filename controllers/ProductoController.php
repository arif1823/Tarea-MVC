<?php
require_once __DIR__ . "/../models/Producto.php";

class ProductoController {

    public function index() {
        $producto = new Producto();
        $productos = $producto->getAll();
        require_once __DIR__ . "/../views/productos/index.php";
    }

    public function create() {
        require_once __DIR__ . "/../views/productos/create.php";
    }

    public function store() {

        $errores = [];

        $nombre = $_POST['nombre'];
        $descripcion = $_POST['descripcion'];
        $precio = $_POST['precio'];
        $stock = $_POST['stock'];

        if(strlen($nombre) < 3){
            $errores[] = "Nombre mínimo 3 caracteres";
        }

        if($precio <= 0){
            $errores[] = "Precio debe ser mayor que 0";
        }

        if($stock < 0){
            $errores[] = "Stock no puede ser negativo";
        }

        if(!empty($errores)){
            require "views/productos/create.php";
            return;
        }

        $producto = new Producto();
        $producto->save($nombre,$descripcion,$precio,$stock);

        header("Location: index.php?controller=producto&action=index");
    }

    public function edit() {
        $producto = new Producto();
        $prod = $producto->getById($_GET['id']);
        require_once __DIR__ . "/../views/productos/edit.php";
    }

    public function update() {

        $producto = new Producto();
        $producto->update(
            $_GET['id'],
            $_POST['nombre'],
            $_POST['descripcion'],
            $_POST['precio'],
            $_POST['stock']
        );

        header("Location: index.php?controller=producto&action=index");
    }

    public function delete() {
        $producto = new Producto();
        $prod = $producto->getById($_GET['id']);
        require_once __DIR__ . "/../views/productos/delete.php";
    }

    public function destroy() {
        $producto = new Producto();
        $producto->delete($_GET['id']);
        header("Location: index.php?controller=producto&action=index");
    }

}
