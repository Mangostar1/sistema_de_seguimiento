<?php
if (isset($_GET["action"]) && $_GET["action"] === "registrar") {
    // 1. Se importan las clases que se usaran en el punto 3 y 4
    require '../model/Empleados.php';
    require '../Utils/utils.php';

    // 2.  Se reciben y sanitizan los datos enviados desde la vista (formulario HTML)
    $nombre_usuario = filter_input(INPUT_POST, 'nombre_usuario', FILTER_SANITIZE_STRING);
    $password = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    $id_rol = filter_input(INPUT_POST, 'id_rol', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_STRING);

    // 3. Se procesa la información
    // Se encripta la contraseña antes de ser guardada
    $password_encript = Utils::encryptParameter($password);

    // 4. Consulta a la base de datos. Se ingresan los datos que vienen de la vista en una tabla SQL
    Empleados::createUser($nombre_usuario, $password_encript, $email, $id_rol);

    // 5. Se redirige al usuario a la vista de login para que pueda iniciar sesión
    header("Location: http://localhost/programacion_8/login.php");
    exit();
}

if (isset($_GET["action"]) && $_GET["action"] === "ingresar") {
    require '../model/Empleados.php';
    require '../Utils/utils.php';
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_STRING);
    $password_ingresada = filter_input(INPUT_POST, 'password', FILTER_SANITIZE_STRING);
    
    $userData = Empleados::getUserByEmail($email);
    $password_decrypt = Utils::decryptParameter($userData->password);

    if ($password_ingresada == $password_decrypt) {
                
        session_start();
        $_SESSION['nombre'] = $userData->nombre_usuario;
        $_SESSION['rol'] = $userData->id_rol;

        header("Location: http://localhost/programacion_8/");
        exit();
    } else {
        header("Location: http://localhost/programacion_8/login.php");
    }
}

?>