<?php
if (isset($_GET["action"]) && $_GET["action"] === "agregar_producto") {
    require '../model/Productos.php';
    require '../Utils/utils.php';

    $nombre_producto = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $sku = filter_input(INPUT_POST, 'sku', FILTER_SANITIZE_STRING);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_SANITIZE_NUMBER_INT);
    $ubicacion = filter_input(INPUT_POST, 'ubicacion', FILTER_SANITIZE_STRING);
    date_default_timezone_set('America/Santiago');
    $fecha_llegada = date('Y-m-d H:i:s');
    $fecha_despacho = null;
    $numero_seguimiento = 'SEG-' . strtoupper(bin2hex(random_bytes(4)));

    Productos::createProduct($nombre_producto, $descripcion, $sku);
    $producto = Productos::getProductIdBySku($sku);
    $id_producto = $producto['id'];

    Productos::createProductSeguimiento($id_producto, $cantidad, $ubicacion, $fecha_llegada, $fecha_despacho, $numero_seguimiento, 1);

    header("Location: http://localhost/programacion_8/seguimiento.php");
    exit();
}

if (isset($_GET["action"]) && $_GET["action"] === "editar_producto") {
    require '../model/Productos.php';
    require '../Utils/utils.php';

    $id_producto = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $nombre = filter_input(INPUT_POST, 'nombre', FILTER_SANITIZE_STRING);
    $sku = filter_input(INPUT_POST, 'sku', FILTER_SANITIZE_STRING);
    $descripcion = filter_input(INPUT_POST, 'descripcion', FILTER_SANITIZE_STRING);
    $numero_seguimiento = filter_input(INPUT_POST, 'seguimiento', FILTER_SANITIZE_STRING);
    $ubicacion = filter_input(INPUT_POST, 'ubicacion', FILTER_SANITIZE_STRING);
    $cantidad = filter_input(INPUT_POST, 'cantidad', FILTER_SANITIZE_NUMBER_INT);
    $fecha_despacho = filter_input(INPUT_POST, 'fecha-despacho', FILTER_SANITIZE_STRING);
    $estado = filter_input(INPUT_POST, 'estado_id', FILTER_SANITIZE_NUMBER_INT);


    Productos::updateProduct($id_producto, $nombre, $sku, $descripcion);
    Productos::updateProductSeguimiento($id_producto, $cantidad, $ubicacion, $fecha_despacho, $estado);

    header("Location: http://localhost/programacion_8/seguimiento.php");
    exit();
}

if (isset($_GET["action"]) && $_GET["action"] === "eliminar_producto") {
    require '../model/Productos.php';
    require '../Utils/utils.php';

    $id_producto = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);

    Productos::deleteProduct($id_producto);
    Productos::deleteProductSeguimiento($id_producto);

    header("Location: http://localhost/programacion_8/seguimiento.php");
    exit();
}

?>