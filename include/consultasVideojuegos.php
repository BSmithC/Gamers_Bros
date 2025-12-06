<?php
// Función para obtener todos los videojuegos (no eliminados)
function obtenerVideojuegos($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE eliminado = FALSE ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Función para obtener videojuegos disponibles (no eliminados)
function obtenerVideojuegosDisponibles($conn) {
    try {
        $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE estado = 1 AND eliminado = FALSE ORDER BY id DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

// Función para obtener un videojuego específico (no eliminado)
function obtenerJuegoPorId($conn, $id) {
    try {
        $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE id = :id AND eliminado = FALSE");
        $stmt->execute(['id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return null;
    }
}

// Función para registrar un nuevo videojuego
function registrarVideojuego($conn, $titulo, $plataforma, $genero, $imagen) {
    try {
        // Procesar la imagen
        $targetDir = "../uploads/games/";
        if (!file_exists($targetDir)) {
            mkdir($targetDir, 0777, true);
        }
        
        $imageFileType = strtolower(pathinfo($imagen["name"], PATHINFO_EXTENSION));
        $fileName = uniqid() . '.' . $imageFileType;
        $targetFile = $targetDir . $fileName;
        
        // Validar imagen
        if ($imagen["size"] > 2000000) {
            throw new Exception("La imagen es demasiado grande");
        }
        if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
            throw new Exception("Solo se permiten archivos JPG, JPEG y PNG");
        }
        
        // Mover imagen
        if (!move_uploaded_file($imagen["tmp_name"], $targetFile)) {
            throw new Exception("Error al subir la imagen");
        }

        $stmt = $conn->prepare("INSERT INTO videojuegos (titulo, plataforma, genero, imagen, estado, eliminado) VALUES (:titulo, :plataforma, :genero, :imagen, 1, FALSE)");
        $stmt->execute([
            'titulo' => $titulo,
            'plataforma' => $plataforma,
            'genero' => $genero,
            'imagen' => $fileName
        ]);
        
        return "Videojuego registrado exitosamente";
    } catch(PDOException $e) {
        return "Error al registrar el videojuego: " . $e->getMessage();
    }
}

// Función para actualizar un videojuego
function actualizarVideojuego($conn, $id, $titulo, $plataforma, $genero, $estado, $imagen = null) {
    try {
        $params = [
            'id' => $id,
            'titulo' => $titulo,
            'plataforma' => $plataforma,
            'genero' => $genero,
            'estado' => $estado
        ];

        $sql = "UPDATE videojuegos SET 
                titulo = :titulo, 
                plataforma = :plataforma, 
                genero = :genero, 
                estado = :estado";

        if ($imagen !== null) {
            $sql .= ", imagen = :imagen";
            $params['imagen'] = $imagen;
        }

        $sql .= " WHERE id = :id AND eliminado = FALSE";

        $stmt = $conn->prepare($sql);
        $stmt->execute($params);

        return true;
    } catch(PDOException $e) {
        return false;
    }
}

// Función para obtener videojuegos alquilados (no eliminados)
function obtenerVideojuegosAlquilados($conn) {
    try {
        $sql = "SELECT v.id, v.titulo, v.plataforma, v.genero, v.estado, v.imagen,
                       a.fecha_alquiler, a.fecha_devolucion, u.usuario as cliente
                FROM videojuegos v
                INNER JOIN alquileres a ON v.id = a.id_videojuego
                INNER JOIN usuarios u ON a.id_cliente = u.id
                WHERE v.estado = 0 AND v.eliminado = FALSE
                ORDER BY a.fecha_alquiler DESC";
        
        $stmt = $conn->prepare($sql);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch(PDOException $e) {
        return [];
    }
}

function alquilarVideojuego($conn, $usuario, $videojuego) {
    try {
        // Iniciamos la transacción
        $conn->beginTransaction();

        // Verificamos nuevamente que el videojuego esté disponible
        $checkStmt = $conn->prepare("SELECT estado FROM videojuegos WHERE id = :id AND eliminado = FALSE FOR UPDATE");
        $checkStmt->execute(['id' => $videojuego['id']]);
        $estado = $checkStmt->fetchColumn();

        if ($estado != 1) {
            throw new Exception("El videojuego ya no está disponible");
        }

        // Insertamos el alquiler
        $stmt = $conn->prepare("INSERT INTO alquileres (id_cliente, id_videojuego, fecha_alquiler, fecha_devolucion) 
                               VALUES (:id_cliente, :id_videojuego, :fecha_alquiler, :fecha_devolucion)");
        $stmt->execute([
            'id_cliente' => $usuario['id'],
            'id_videojuego' => $videojuego['id'],
            'fecha_alquiler' => $_POST['fecha_alquiler'],
            'fecha_devolucion' => $_POST['fecha_devolucion']
        ]);

        // Actualizamos el estado del videojuego
        $stmtUpdate = $conn->prepare("UPDATE videojuegos SET estado = 0 WHERE id = :id");
        $stmtUpdate->execute(['id' => $videojuego['id']]);

        // Si todo salió bien, confirmamos la transacción
        $conn->commit();
        return True;

    } catch (PDOException $e) {
        // Si algo salió mal, revertimos los cambios
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return "Error en el alquiler: " . $e->getMessage();
    } catch (Exception $e) {
        // Para otras excepciones
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        return $e->getMessage();
    }
}