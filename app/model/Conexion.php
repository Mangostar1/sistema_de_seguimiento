<?php
class Conexion extends PDO {

    // Tipo de base de datos utilizada (MySQL)
    private $tipo_de_base = 'mysql';

    // Servidor donde se encuentra la base de datos
    private $host = 'localhost';

    // Nombre de la base de datos
    private $nombre_de_base = "abc_logistica";

    // Credenciales de acceso
    private $usuario = "root";
    private $contrasena = "";

    public function __construct() {
        // Se establece la conexión utilizando PDO
        try {

            // Sobreescribo el método constructor de la clase PDO.
            parent::__construct($this->tipo_de_base . ':host=' . $this->host . ';dbname=' . $this->nombre_de_base, $this->usuario, $this->contrasena, array(PDO::MYSQL_ATTR_INIT_COMMAND => 'SET NAMES \'UTF8\''));
        } catch (PDOException $e) {

             // Mensaje de error en caso de fallo de conexión
            echo 'Ha surgido un error y no se puede conectar a la base de datos. Detalle: ' . $e->getMessage();
            exit;
        }
    }
}