<?php 
include_once("../include/consultasVideojuegos.php");
include_once("../include/consultasUsuarios.php"); // Añadimos el include para usuarios

session_start();
if (!isset($_SESSION['usuario']) || $_SESSION['rol'] !== 'admin') {
    header("Location: ../index.php");
    exit();
}

$mensaje = ''; 
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar_videojuego'])) {
    $titulo = $_POST['titulo'];
    $plataforma = $_POST['plataforma'];
    $genero = $_POST['genero'];
    
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] === UPLOAD_ERR_OK) {
        $mensaje = registrarVideojuego($conn, $titulo, $plataforma, $genero, $_FILES['imagen']);
    } else {
        $mensaje = "Error: Debe seleccionar una imagen";
    }
}

// Obtener todos los videojuegos y usuarios
$videojuegos = obtenerVideojuegos($conn);
$usuarios = obtenerUsuarios($conn); // Añadimos esta línea
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gamer Bro's - Panel de Administración</title>
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/8798/8798157.png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
</head>
<body class="bg-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col