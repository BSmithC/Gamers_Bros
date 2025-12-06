<?php
require_once("./include/conexion.php");
require_once ("./include/consultasUsuarios.php");

$mensaje = '';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usuario = $_POST['usuario'];
    $contraseña = $_POST['contraseña'];
    $mensaje = validarUsuario($conn, $usuario, $contraseña);
    if (!$mensaje) {
        if ($_SESSION['rol'] === 'admin') {
            header("Location: /Gamers_Bros/php/admin_panel.php");
        } else {
            header("Location: /Gamers_Bros/php/carrito.php");
        }
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamer Bro's - Iniciar Sesion</title>
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/8798/8798157.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-dark">