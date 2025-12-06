<?php
session_start();
require_once ("./Head_and_foot/index/head_index.php");
require_once ("./include/consultasUsuarios.php");
?>

<div class="container min-vh-100 d-flex justify-content-center align-items-center py-5">
    <div class="card shadow-lg" style="max-width: 400px; width: 100%;">
        <div class="card-body bg-dark-subtle p-4">
            <!-- Logo y Título -->
            <div class="text-center mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/8798/8798157.png" 
                     alt="Logo" 
                     class="mb-3"
                     style="width: 80px; height: 80px;">
                <h2 class="fw-bold mb-2">Gamer Bro's</h2>
                <p class="text-muted">Inicia sesión para continuar</p>
            </div>

            <?php if ($mensaje): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                    <?php echo $mensaje; ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <form method="POST" action="index.php">
                <div class="mb-4">
                    <div class="form-floating">
                        <input type="text" 
                               class="form-control bg-dark text-light border-0" 
                               id="usuario" 
                               name="usuario" 
                               placeholder="Usuario"
                               required>
                        <label for="usuario">
                            <i class="bi bi-person-fill me-2"></i>Usuario
                        </label>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="form-floating">
                        <input type="password" 
                               class="form-control bg-dark text-light border-0" 
                               id="contraseña" 
                               name="contraseña" 
                               placeholder="Contraseña"
                               required>
                        <label for="contraseña">
                            <i class="bi bi-lock-fill me-2"></i>Contraseña
                        </label>
                    </div>
                </div>

                <div class="d-grid gap-2 mb-4">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-box-arrow-in-right me-2"></i>
                        Iniciar Sesión
                    </button>
                </div>

                <div class="text-center">
                    <p class="mb-0">
                        ¿Aun no te has registrado? 
                        <a href="./php/registro_cliente.php" class="text-primary text-decoration-none fw-bold">
                            Regístrate aquí
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>
</div>

<style>
/* Estilos personalizados para el formulario */
.form-control {
    border-radius: 8px;
    padding: 1rem 1rem 1rem 2.5rem;
}

.form-floating label {
    padding-left: 2.5rem;
}

.form-floating>.form-control:focus~label,
.form-floating>.form-control:not(:placeholder-shown)~label {
    padding-left: 1rem;
    color: #6c757d;
}

.form-control:focus {
    box-shadow: 0 0 0 3px rgba(13, 110, 253, 0.25);
}

/* Animación del logo */
@keyframes float {
    0% {
        transform: translateY(0px);
    }
    50% {
        transform: translateY(-10px);
    }
    100% {
        transform: translateY(0px);
    }
}

img {
    animation: float 3s ease-in-out infinite;
}

/* Efecto hover en el botón */
.btn-primary {
    transition: all 0.3s ease;
}

.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(13, 110, 253, 0.3);
}

/* Estilos para los campos del formulario */
.form-control:focus {
    background-color: #2b3035 !important;
    color: #fff !important;
}

.form-floating label {
    color: #adb5bd;
}

/* Estilo para el card */
.card {
    backdrop-filter: blur(10px);
    border: 1px solid rgba(255, 255, 255, 0.1);
    border-radius: 15px;
}

/* Efecto de hover en el enlace de registro */
a.text-decoration-none:hover {
    color: #0d6efd !important;
    text-decoration: underline !important;
}
</style>

<?php require_once ("./Head_and_foot/index/foot_index.php"); ?>