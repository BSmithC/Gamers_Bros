<?php
session_start();
require_once("../../include/conexion.php");
require_once("../../include/consultasVideojuegos.php");

if (!isset($_SESSION['usuario']) || ($_SESSION['rol'] !== 'admin' && $_SESSION['rol'] !== 'cliente')) {
   header("Location: ../../index.php");
   exit();
}

// Si viene de un link directo, obtener el ID del videojuego
$id_videojuego = isset($_GET['id']) ? $_GET['id'] : null;

// Obtener videojuegos disponibles
$stmt = $conn->prepare("SELECT id, titulo, imagen FROM videojuegos WHERE estado = 1 AND eliminado = FALSE");
$stmt->execute();
$videojuegos = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Obtener datos del usuario
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = :usuario");
        $stmt->execute(['usuario' => $_SESSION['usuario']]);
        $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$usuario) {
            throw new Exception("Error al identificar el usuario");
        }

        // Obtener datos del videojuego
        $stmt = $conn->prepare("SELECT id from videojuegos WHERE id = :id AND estado = 1");
        $stmt->execute(['id' => $_POST['id_videojuego']]);
        $videojuego = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$videojuego) {
            throw new Exception("El videojuego no está disponible");
        }

        if (isset($_POST['alquilarBoton'])) {
            // La función alquilarVideojuego maneja su propia transacción
            $resultado = alquilarVideojuego($conn, $usuario, $videojuego);

            if ($resultado === True) {
                echo "<script>
                    alert('Alquiler completado exitosamente'); 
                    window.location.href = '../shop.php';
                </script>";
                exit;
            } else {
                throw new Exception($resultado);
            }
        }
    } catch(Exception $e) {
        $error = $e->getMessage();
    }
}

// Obtener detalles del juego si viene preseleccionado
$juegoSeleccionado = null;
if ($id_videojuego) {
    $stmt = $conn->prepare("SELECT * FROM videojuegos WHERE id = :id AND estado = 1 AND eliminado = FALSE");
    $stmt->execute(['id' => $id_videojuego]);
    $juegoSeleccionado = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alquiler de Videojuego - Gamer Bro's</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link rel="icon" type="image/x-icon" href="https://cdn-icons-png.flaticon.com/512/8798/8798157.png">
</head>
<body class="bg-dark">
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-12 col-md-8 col-lg-6">
                <!-- Logo y Título -->
                <div class="text-center mb-4">
                    <img src="https://cdn-icons-png.flaticon.com/512/8798/8798157.png" 
                         alt="Logo" 
                         class="logo-rental mb-3"
                         style="width: 60px; height: 60px;">
                    <h2 class="fw-bold text-light">Alquiler de Videojuego</h2>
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

                        <!-- Vista previa del juego seleccionado -->
                        <?php if ($juegoSeleccionado): ?>
                            <div class="text-center mb-4">
                                <div class="selected-game-preview">
                                    <?php if (!empty($juegoSeleccionado['imagen'])): ?>
                                        <img src="../../uploads/games/<?= htmlspecialchars($juegoSeleccionado['imagen']) ?>"
                                             alt="<?= htmlspecialchars($juegoSeleccionado['titulo']) ?>"
                                             class="img-fluid rounded mb-3"
                                             style="max-height: 200px;">
                                    <?php endif; ?>
                                    <h4 class="mb-3"><?= htmlspecialchars($juegoSeleccionado['titulo']) ?></h4>
                                </div>
                            </div>
                        <?php endif; ?>

                        <form method="POST" class="needs-validation" novalidate>
                            <div class="mb-4">
                                <label for="id_videojuego" class="form-label">Videojuego</label>
                                <select name="id_videojuego" class="form-select" required <?= $juegoSeleccionado ? 'disabled' : '' ?>>
                                    <option value="">Seleccione un juego</option>
                                    <?php foreach ($videojuegos as $juego): ?>
                                        <option value="<?= $juego['id'] ?>" 
                                                <?= ($juegoSeleccionado && $juegoSeleccionado['id'] == $juego['id']) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($juego['titulo']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                                <?php if ($juegoSeleccionado): ?>
                                    <input type="hidden" name="id_videojuego" value="<?= $juegoSeleccionado['id'] ?>">
                                <?php endif; ?>
                            </div>

                            <div class="mb-4">
                                <label for="fecha_alquiler" class="form-label">Fecha de Alquiler</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                    <input type="date" name="fecha_alquiler" class="form-control" required 
                                           min="<?= date('Y-m-d') ?>" 
                                           value="<?= date('Y-m-d') ?>">
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="fecha_devolucion" class="form-label">Fecha de Devolución</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-calendar-check"></i></span>
                                    <input type="date" name="fecha_devolucion" class="form-control" required 
                                           min="<?= date('Y-m-d', strtotime('+1 day')) ?>">
                                </div>
                                <div class="form-text">
                                    <i class="bi bi-info-circle me-1"></i>
                                    La fecha de devolución debe ser posterior a la fecha de alquiler
                                </div>
                            </div>

                            <div class="d-grid gap-2">
                                <button name="alquilarBoton" type="submit" class="btn btn-primary">
                                    <i class="bi bi-cart-check-fill me-2"></i>Confirmar Alquiler
                                </button>
                                <a href="../shop.php" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Volver a la Tienda
                                </a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .logo-rental {
        animation: float 3s ease-in-out infinite;
    }

    @keyframes float {
        0% { transform: translateY(0px); }
        50% { transform: translateY(-10px); }
        100% { transform: translateY(0px); }
    }

    .selected-game-preview img {
        transition: transform 0.3s ease;
        max-width: 100%;
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    .selected-game-preview img:hover {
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

    .input-group-text {
        background-color: #2b3035;
        border: none;
    }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Validación del formulario
        var forms = document.querySelectorAll('.needs-validation');
        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });

        // Validación de fechas
        const fechaAlquiler = document.querySelector('input[name="fecha_alquiler"]');
        const fechaDevolucion = document.querySelector('input[name="fecha_devolucion"]');

        fechaAlquiler.addEventListener('change', function() {
            const minDevolucion = new Date(this.value);
            minDevolucion.setDate(minDevolucion.getDate() + 1);
            fechaDevolucion.min = minDevolucion.toISOString().split('T')[0];

            if (fechaDevolucion.value && fechaDevolucion.value < fechaDevolucion.min) {
                fechaDevolucion.value = fechaDevolucion.min;
            }
        });
    });
    </script>
</body>
</html>