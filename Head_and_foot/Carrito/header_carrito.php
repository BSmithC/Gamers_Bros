<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Carrito de Alquiler - Gamers Bros</title>
</head>
<body>
    <header>
        <div class="container">
            <h1>Gamers Bros - Carrito</h1>
            <nav>
                <ul>
                    <li><a href="../index.php">Inicio</a></li>
                    <li><a href="../php/shop.php">Tienda</a></li>
                    <li><a href="../php/carrito.php">Carrito (<?php echo isset($_SESSION['carrito']) ? count($_SESSION['carrito']) : 0; ?>)</a></li>
                    <li><a href="../php/admin_panel.php">Panel Admin</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
