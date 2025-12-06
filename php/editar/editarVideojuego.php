<?php
require_once("../../include/conexion.php");
require_once("../../include/consultasUsuarios.php");
require_once("../../include/consultasVideojuegos.php");

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $juego = obtenerJuegoPorId($conn, $id);
    if (!$juego) {
        header("Location: ../admin_panel.php");
        exit();
    }
} else {
    header("Location: ../admin_panel.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    try {
        $titulo = $_POST['titulo'];
        $plataforma = $_POST['plataforma'];
        $genero = $_POST['genero'];
        $estado = isset($_POST['estado']) ? 1 : 0;
        
        // Manejo de la imagen
        $imagen_actual = $juego['imagen'];
        
        if (isset($_FILES['imagen']) && $_FILES['imagen']['size'] > 0) {
            $targetDir = "../../uploads/games/";
            $imageFileType = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
            $fileName = uniqid() . '.' . $imageFileType;
            $targetFile = $targetDir . $fileName;

            if ($_FILES['imagen']['size'] > 2000000) {
                throw new Exception("La imagen es demasiado grande");
            }
            if ($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg") {
                throw new Exception("Solo se permiten archivos JPG, JPEG y PNG");
            }

            if (move_uploaded_file($_FILES['imagen']['tmp_name'], $targetFile)) {
                if ($imagen_actual && file_exists($targetDir . $imagen_actual)) {
                    unlink($targetDir . $imagen_actual);
                }
                $imagen_actual = $fileName;
            }
        }

        $stmt = $conn->prepare("UPDATE videojuegos SET titulo = :titulo, plataforma = :plataforma, genero = :genero, estado = :estado, imagen = :imagen WHERE id = :id");
        $stmt->execute([
            'titulo' => $titulo,
            'plataforma' => $plataforma,
            'genero' => $genero,
            'estado' => $estado,
            'imagen' => $imagen_actual,
            'id' => $id
        ]);

        header("Location: ../admin_panel.php?mensaje=actualizado");
        exit();
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Videojuego - Gamer Bro's</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/8798/8798157.png">
</head>
<body class="bg-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <div class="text-center mb-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/8798/8798157.png" 
                         alt="Logo" 
                         class="logo-edit mb-3"
                         style="width: 60px; height: 60px;">
                    <h2 class="fw-bold text-light">Editar Videojuego</h2>
                </div>

                <div class="card shadow-lg">
                    <div class="card-body bg-dark-subtle p-4">
                        <?php if (isset($error)): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <?= $error ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                            <!-- Vista previa de imagen actual -->
                            <div class="mb-4 text-center">
                                <label class="form-label">Imagen Actual</label>
                                <br>
                                <div class="position-relative d-inline-block">
                                    <?php if (!empty($juego['imagen']) && file_exists("../../uploads/games/" . $juego['imagen'])): ?>
                                        <img src="../../uploads/games/<?= htmlspecialchars($juego['imagen']) ?>" 
                                             class="rounded preview-image mb-2"
                                             alt="Imagen actual"
                                             style="max-height: 200px; max-width: 100%;">
                                    <?php else: ?>
                                        <div class="alert alert-info">
                                            <i class="bi bi-image me-2"></i>No hay imagen establecida
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="titulo" class="form-label">Título</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-controller"></i></span>
                                    <input type="text" class="form-control" id="titulo" name="titulo" 
                                           value="<?= htmlspecialchars($juego['titulo']) ?>" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="plataforma" class="form-label">Plataforma</label>
                                <select class="form-select" id="plataforma" name="plataforma" required>
                                    <option value="">Seleccionar plataforma</option>
                                    <?php 
                                    $plataformas = ['PS4', 'PS5', 'XBOX', 'PC', 'SWITCH'];
                                    foreach($plataformas as $plat): ?>
                                        <option value="<?= $plat ?>" <?= $juego['plataforma'] == $plat ? 'selected' : '' ?>>
                                            <?= $plat ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="genero" class="form-label">Género</label>
                                <select class="form-select" id="genero" name="genero" required>
                                    <option value="">Seleccionar género</option>
                                    <?php 
                                    $generos = ['Acción', 'Aventura', 'RPG', 'Deportes', 'Estrategia', 'Shooter'];
                                    foreach($generos as $gen): ?>
                                        <option value="<?= $gen ?>" <?= $juego['genero'] == $gen ? 'selected' : '' ?>>
                                            <?= $gen ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label for="imagen" class="form-label">Cambiar Imagen</label>
                                <input type="file" class="form-control" id="imagen" name="imagen" accept="image/*">
                                <div class="form-text">Formatos: JPG, PNG. Máx: 2MB</div>
                            </div>

                            <div class="mb-4 form-check">
                                <input type="checkbox" class="form-check-input" id="estado" name="estado" 
                                       <?= $juego['estado'] ? 'checked' : '' ?>>
                                <label class="form-check-label" for="estado">¿Está disponible?</label>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">
                                    <i class="bi bi-check-circle-fill me-2"></i>Guardar Cambios
                                </button>
                                <a href="../admin_panel.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Volver
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .logo-edit {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .preview-image {
        transition: transform 0.3s ease;
    }

    .preview-image:hover {
        transform: scale(1.05);
    }

    .form-control, .form-select {
        transition: all 0.3s ease;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    }

    .btn {
        transition: all 0.3s ease;
    }

    .btn:hover {
        transform: translateY(-2px);
    }

    .card {
        transition: all 0.3s ease;
    }

    .card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .form-check-input {
        cursor: pointer;
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    // Validación del formulario
    (function () {
        'use strict'
        var forms = document.querySelectorAll('.needs-validation')
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault()
                    event.stopPropagation()
                }
                form.classList.add('was-validated')
            }, false)
        })
    })()
    </script>
</body>
</html>