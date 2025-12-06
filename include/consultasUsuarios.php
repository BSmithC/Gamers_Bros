<?php
require_once ("conexion.php");

function validarUsuario($conn, $nombreUsuario, $contraseña) {
    $stmt = $conn->prepare("SELECT * FROM usuarios WHERE usuario = :usuario");
    $stmt->bindParam(':usuario', $nombreUsuario);
    $stmt->execute();
    $datosUsuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($datosUsuario && password_verify($contraseña, $datosUsuario['contraseña'])) {
        $_SESSION['usuario'] = $datosUsuario['usuario'];
        $_SESSION['rol'] = $datosUsuario['rol'];
        
        if ($datosUsuario['rol'] === 'admin') { 
            header("Location: ../php/admin_panel.php");
        } else {
            header("Location: ../php/shop.php");
        }
        exit();
    } else {
        return 'Usuario o contraseña incorrectos.';
    }
}

function obtenerUsuarios($conn) {
    try {
        $stmt = $conn->prepare("SELECT id, usuario, nombre, apellido, email FROM usuarios");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function registrarUsuario($conn, $usuario, $nombre, $apellido, $email, $telefono, $contraseña) {
    try {
        // Hashear la contraseña antes de guardarla
        $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);

        // Insertar nuevo usuario
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, nombre, apellido, email, telefono, contraseña) 
                            VALUES (:usuario, :nombre, :apellido, :email, :telefono, :contrasena)");
        
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':contrasena', $contraseñaHash);
        
        $stmt->execute();
        return "Cliente registrado exitosamente.";
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}

function registrarAdmin($conn, $usuario, $nombre, $apellido, $email, $telefono, $contraseña, $rol) {
    try {
        // Hashear la contraseña antes de guardarla
        $contraseñaHash = password_hash($contraseña, PASSWORD_DEFAULT);

        // Insertar nuevo usuario
        $rol = 'admin';
        $stmt = $conn->prepare("INSERT INTO usuarios (usuario, nombre, apellido, email, telefono, contraseña, rol) 
                            VALUES (:usuario, :nombre, :apellido, :email, :telefono, :contrasena, :rol)");
        
        $stmt->bindParam(':usuario', $usuario);
        $stmt->bindParam(':nombre', $nombre);
        $stmt->bindParam(':apellido', $apellido);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':telefono', $telefono);
        $stmt->bindParam(':contrasena', $contraseñaHash);
        $stmt->bindParam(':rol', $rol);

        $stmt->execute();
        return "Cliente registrado exitosamente.";
    } catch (PDOException $e) {
        return "Error: " . $e->getMessage();
    }
}