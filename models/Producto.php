<?php
require_once __DIR__ . "/../config/database.php";

class Producto {

    private $db;

    public function __construct() {
        $this->db = Database::connect();
    }

    public function getAll() {
        return $this->db->query("SELECT * FROM productos");
    }

    public function getById($id) {
        return $this->db->query("SELECT * FROM productos WHERE id=$id")->fetch_object();
    }

    public function save($nombre, $descripcion, $precio, $stock) {
        $sql = "INSERT INTO productos VALUES (NULL,'$nombre','$descripcion',$precio,$stock,NOW())";
        return $this->db->query($sql);
    }

    public function update($id, $nombre, $descripcion, $precio, $stock) {
        $sql = "UPDATE productos SET 
                nombre='$nombre',
                descripcion='$descripcion',
                precio=$precio,
                stock=$stock
                WHERE id=$id";
        return $this->db->query($sql);
    }

    public function delete($id) {
        return $this->db->query("DELETE FROM productos WHERE id=$id");
    }
}
