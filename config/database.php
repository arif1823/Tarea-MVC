<?php

class Database {

    public static function connect(){

        $host = "localhost";
        $user = "root";
        $pass = "Aries123";
        $db   = "tienda";

        $conexion = new mysqli($host, $user, $pass, $db);

        if($conexion->connect_error){
            die("Error de conexión: " . $conexion->connect_error);
        }

        return $conexion;
    }

}
