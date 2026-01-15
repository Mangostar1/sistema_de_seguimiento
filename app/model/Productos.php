<?php

require_once 'Conexion.php';

class Productos
{

    /* CREATE */
    public static function createProduct($name, $descripcion, $sku)
    {
        try {
            $conexion = new Conexion();
            $sql = "INSERT INTO productos (nombre, descripcion, sku) 
                    VALUES (?,?,?)";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $name);
            $query->bindParam(2, $descripcion);
            $query->bindParam(3, $sku);
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    /* GET ALL */
    public static function getAllProducts()
    {
        try {
            $conexion = new Conexion();

            $sql = "SELECT 
                    p.id AS producto_id,
                    p.nombre,
                    p.descripcion,
                    p.sku,
                    sp.id AS seguimiento_id,
                    sp.cantidad,
                    sp.ubicacion,
                    sp.fecha_llegada,
                    sp.fecha_despacho,
                    sp.numero_seguimiento,
                    sp.estado_id
                FROM productos p
                LEFT JOIN seguimiento_producto sp 
                    ON sp.id_producto = p.id
                ORDER BY p.id DESC";

            $query = $conexion->prepare($sql);
            $query->execute();

            return $query->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return [];
        }
    }


    /* GET BY ID */
    public static function getProductById($id)
    {
        try {
            $conexion = new Conexion();

            $sql = "SELECT 
                    p.id AS producto_id,
                    p.nombre,
                    p.descripcion,
                    p.sku,
                    sp.id AS seguimiento_id,
                    sp.cantidad,
                    sp.ubicacion,
                    sp.fecha_llegada,
                    sp.fecha_despacho,
                    sp.numero_seguimiento,
                    sp.estado_id
                FROM productos p
                INNER JOIN seguimiento_producto sp 
                    ON sp.id_producto = p.id
                WHERE p.id = ?";

            $query = $conexion->prepare($sql);
            $query->bindParam(1, $id);
            $query->execute();

            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return null;
        }
    }


    public static function getProductIdBySku($sku)
    {
        try {
            $conexion = new Conexion();
            $sql = "SELECT id FROM productos WHERE sku = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $sku);
            $query->execute();
            return $query->fetch(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            return null;
        }
    }

    /* UPDATE */
    public static function updateProduct($id, $name, $descripcion, $sku)
    {
        try {
            $conexion = new Conexion();
            $sql = "UPDATE productos 
                    SET nombre = ?, descripcion = ?, sku = ?
                    WHERE id = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $name);
            $query->bindParam(2, $descripcion);
            $query->bindParam(3, $sku);
            $query->bindParam(4, $id, PDO::PARAM_INT);
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    /* DELETE */
    public static function deleteProduct($id)
    {
        try {
            $conexion = new Conexion();
            $sql = "DELETE FROM productos WHERE id = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $id, PDO::PARAM_INT);
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    public static function createProductSeguimiento($id_producto, $cantidad, $ubicacion, $fecha_llegada, $fecha_despacho, $numero_seguimiento, $estado_id)
    {
        try {
            $conexion = new Conexion();
            $sql = "INSERT INTO seguimiento_producto (id_producto, cantidad, ubicacion, fecha_llegada, fecha_despacho, numero_seguimiento, estado_id) 
                    VALUES (?,?,?,?,?,?,?)";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $id_producto);
            $query->bindParam(2, $cantidad);
            $query->bindParam(3, $ubicacion);
            $query->bindParam(4, $fecha_llegada);
            $query->bindParam(5, $fecha_despacho);
            $query->bindParam(6, $numero_seguimiento);
            $query->bindParam(7, $estado_id);
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    public static function updateProductSeguimiento($id_producto, $cantidad, $ubicacion, $fecha_despacho, $estado_id)
    {
        try {
            $conexion = new Conexion();
            $sql = "UPDATE seguimiento_producto 
                SET cantidad = ?, ubicacion = ?, fecha_despacho = ?, estado_id = ? WHERE id_producto = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $cantidad);
            $query->bindParam(2, $ubicacion);
            $query->bindParam(3, $fecha_despacho);
            $query->bindParam(4, $estado_id);
            $query->bindParam(5, $id_producto);
            $query->execute();
        } catch (\Exception $e) {
        }
    }

    public static function deleteProductSeguimiento($id_producto)
    {
        try {
            $conexion = new Conexion();
            $sql = "DELETE FROM seguimiento_producto WHERE id_producto = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $id_producto);
        } catch (\Exception $e) {
        }
    }

    public static function getProductSeguimientoById($id_producto)
    {
        try {
            $conexion = new Conexion();

            $sql = "SELECT * FROM seguimiento_producto WHERE id_producto = ?";
            $query = $conexion->prepare($sql);
            $query->bindParam(1, $id_producto);
            $query->execute();

            return $query->fetch(PDO::FETCH_OBJ);
        } catch (\Exception $e) {
        }
    }
}
