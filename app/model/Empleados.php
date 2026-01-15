<?php

// 1. Se invoca la Conexion a la base de datos
require_once 'Conexion.php';

class Empleados{

    // 2. Metodo para realizar la consulta a la base de datos
    // Se le pasan los datos por parametros al metodo
    public static function createUser($name, $password, $email, $rol_id){
        try {
            // 3. Se realzia la conexion a la base de datos
            $conexion = new Conexion();
            $sql = "INSERT INTO empleados (nombre_usuario, password, email, rol_id) 
                         VALUES(?,?,?,?)";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $name);
            $query->bindParam(2, $password);
            $query->bindParam(3, $email);
            $query->bindParam(4, $rol_id);

            // 4. Se ejecuta la consulta y se insertan los datos en la base de datos
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    public static function getUserByEmail($email){
        try {
          $conexion = new Conexion();
          $sql = "SELECT nombre_usuario, password, rol_id FROM empleados WHERE email = ?";
          $query = $conexion->prepare($sql);
          $query->bindParam(1, $email);
          $query->execute();
          $response = $query->fetch(PDO::FETCH_OBJ);
          return $response;
        } catch (\Exception $e) {

        }
    }
}


?>