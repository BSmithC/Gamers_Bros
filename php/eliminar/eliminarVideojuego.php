<?php
include_once("../../include/conexion.php");

try {
    if (isset($_GET['id'])) {
        $id = $_GET['id'];
        
        // Obtenemos la información del juego
        $stmtSelect = $conn->prepare("SELECT imagen FROM videojuegos WHERE id = :id");
        $stmtSelect->execute(['id' => $id]);
        $juego = $stmtSelect->fetch(PDO::FETCH_ASSOC);

        // Iniciamos la transacción
        $conn->beginTransaction();

        // Marcamos el videojuego como eliminado y no disponible
        // Usamos valores numéricos explícitos: 1 para TRUE, 0 para FALSE
        $stmtUpdate = $conn->prepare("UPDATE videojuegos SET eliminado = 1, estado = 0 WHERE id = :id");
        
        if ($stmtUpdate->execute(['id' => $id])) {
            // Si hay una imagen asociada, la eliminamos
            if (!empty($juego['imagen'])) {
                $rutaImagen = "../../uploads/games/" . $juego['imagen'];
                if (file_exists($rutaImagen)) {
                    if (!unlink($rutaImagen)) {
                        throw new Exception("No se pudo eliminar la imagen del servidor.");
                    }
                }
            }

            // Confirmamos la transacción
            $conn->commit();
            header("Location: ../admin_panel.php?mensaje=eliminado");
            exit();
        } else {
            throw new Exception("Error al marcar el videojuego como eliminado.");
        }
    } else {
        throw new Exception("ID de videojuego no especificado.");
    }
} catch (Exception $e) {
    // Revertimos la transacción si algo salió mal
    if ($conn->inTransaction()) {
        $conn->rollBack();
    }

    // Redirigimos con el mensaje de error
    header("Location: ../admin_panel.php?error=" . urlencode($e->getMessage()));
    exit();
}
?>