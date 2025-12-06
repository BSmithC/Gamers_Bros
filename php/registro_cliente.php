<?php
include_once("../Head_and_foot/registro/head_registro.php");

$mensaje = '';
$tipoMensaje = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['registrar'])) {
    try {
        // Obtener y limpiar datos
        $usuario = isset($_POST['usuario']) ? trim($_POST['usuario']) : null;
        $nombre = isset($_POST['nombre']) ? trim($_POST['nombre']) : null;
        $apellido = isset($_POST['apellido']) ? trim($_POST['apellido']) : null;
        $email = isset($_POST['email']) ? trim($_POST['email']) : null;
        $telefono = isset($_POST['telefono']) ? trim($_POST['telefono']) : null;
        $contraseña = isset($_POST['contraseña']) ? $_POST['contraseña'] : null;
        $contraseña2 = isset($_POST['contraseña2']) ? $_POST['contraseña2'] : null;
        $adminpass = isset($_POST['adminpass']) ? trim($_POST['adminpass']) : '';

        // Validaciones
        if (!$usuario || !$nombre || !$apellido || !$email || !$telefono || !$contraseña || !$contraseña2) {
            throw new Exception('Todos los campos son obligatorios.');
        }

        if ($contraseña !== $contraseña2) {
            throw new Exception('Las contraseñas no coinciden.');
        }

        // Verificar usuario duplicado
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE usuario = ?");
        $stmt->execute([$usuario]);
        if ($stmt->fetch()) {
            throw new Exception('El nombre de usuario ya está en uso.');
        }

        // Verificar email duplicado
        $stmt = $conn->prepare("SELECT id FROM usuarios WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            throw new Exception('El correo electrónico ya está registrado.');
        }

        // Determinar rol
        $rol = 'cliente';
        if (!empty($adminpass)) {
            if ($adminpass === "soyadmin123") {
                $rol = 'admin';
            } else {
                throw new Exception('Clave de administrador incorrecta.');
            }
        }

        // Comenzar transacción
        $conn->beginTransaction();

        // Preparar la consulta de inserción
        $sql = "INSERT INTO usuarios (usuario, nombre, apellido, email, telefono, contraseña, rol) 
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        
        // Hash de la contraseña
        $hashedPassword = password_hash($contraseña, PASSWORD_DEFAULT);

        // Ejecutar la inserción
        $result = $stmt->execute([
            $usuario,
            $nombre,
            $apellido,
            $email,
            $telefono,
            $hashedPassword,
            $rol
        ]);

        if ($result) {
            $conn->commit();
            $tipoMensaje = 'success';
            $mensaje = '¡Cuenta ' . ($rol === 'admin' ? 'de administrador' : 'de usuario') . ' creada exitosamente! Serás redirigido al login en 3 segundos.';
            echo "<script>
                setTimeout(function() {
                    window.location.href = '../index.php';
                }, 3000);
            </script>";
        } else {
            throw new Exception('Error al registrar el usuario.');
        }

    } catch (Exception $e) {
        if ($conn->inTransaction()) {
            $conn->rollBack();
        }
        $mensaje = $e->getMessage();
        $tipoMensaje = 'danger';
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-12 col-md-8 col-lg-6">
            <!-- Logo y Título -->
            <div class="text-center mb-4">
                <img src="https://cdn-icons-png.flaticon.com/512/8798/8798157.png" 
                     alt="Logo" 
                     class="logo-register mb-3"
                     style="width: 60px; height: 60px;">
                <h2 class="fw-bold text-light">Registro de Nuevo Cliente</h2>
                <p class="text-muted">¡Únete a nuestra comunidad gamer!</p>
            </div>

            <div class="card shadow-lg">
                <div class="card-body bg-dark-subtle p-4">
                    <!-- Botón Volver -->
                    <div class="mb-4">
                        <a href="../index.php" class="btn btn-outline-danger">
                            <i class="bi bi-arrow-left"></i> Volver a la página principal
                        </a>
                    </div>

                    <?php if (isset($mensaje) && !empty($mensaje)): ?>
                        <div class="alert alert-<?php echo $tipoMensaje; ?> alert-dismissible fade show" role="alert">
                            <div class="d-flex align-items-center">
                                <?php if ($tipoMensaje === 'success'): ?>
                                    <i class="bi bi-check-circle-fill me-2 fs-4"></i>
                                <?php else: ?>
                                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                                <?php endif; ?>
                                <div>
                                    <?php echo $mensaje; ?>
                                    <?php if ($tipoMensaje === 'success'): ?>
                                        <div class="progress mt-2" style="height: 3px;">
                                            <div class="progress-bar progress-bar-striped progress-bar-animated" 
                                                role="progressbar" 
                                                style="width: 0%"
                                                id="redirectProgressBar">
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>

                        <?php if ($tipoMensaje === 'success'): ?>
                            <script>
                            let progressBar = document.getElementById('redirectProgressBar');
                            let width = 0;
                            const duration = 3000;
                            const interval = 30;
                            const steps = duration / interval;
                            const increment = 100 / steps;

                            const animation = setInterval(() => {
                                if (width >= 100) {
                                    clearInterval(animation);
                                } else {
                                    width += increment;
                                    progressBar.style.width = width + '%';
                                }
                            }, interval);
                            
                            document.querySelector('form').style.opacity = '0.7';
                            document.querySelector('form').style.pointerEvents = 'none';
                            </script>
                        <?php endif; ?>
                    <?php endif; ?>

                    <form method="POST" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" 
                          autocomplete="off" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="usuario" class="form-label">Nombre de usuario</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <input type="text" class="form-control bg-dark border-0 text-light" 
                                       id="usuario" name="usuario" required
                                       value="<?php echo isset($_POST['usuario']) ? htmlspecialchars($_POST['usuario']) : ''; ?>">
                                <div class="invalid-feedback">
                                    Por favor ingresa un nombre de usuario.
                                </div>
                            </div>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nombre" class="form-label">Nombre</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-0">
                                        <i class="bi bi-person-vcard"></i>
                                    </span>
                                    <input type="text" class="form-control bg-dark border-0 text-light" 
                                           id="nombre" name="nombre" required
                                           value="<?php echo isset($_POST['nombre']) ? htmlspecialchars($_POST['nombre']) : ''; ?>">
                                    <div class="invalid-feedback">
                                        Por favor ingresa tu nombre.
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label for="apellido" class="form-label">Apellido</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-dark border-0">
                                        <i class="bi bi-person-vcard-fill"></i>
                                    </span>
                                    <input type="text" class="form-control bg-dark border-0 text-light" 
                                           id="apellido" name="apellido" required
                                           value="<?php echo isset($_POST['apellido']) ? htmlspecialchars($_POST['apellido']) : ''; ?>">
                                    <div class="invalid-feedback">
                                        Por favor ingresa tu apellido.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-envelope-fill"></i>
                                </span>
                                <input type="email" class="form-control bg-dark border-0 text-light" 
                                       id="email" name="email" required
                                       value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                                <div class="invalid-feedback">
                                    Por favor ingresa un email válido.
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="telefono" class="form-label">Teléfono</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-telephone-fill"></i>
                                </span>
                                <input type="tel" class="form-control bg-dark border-0 text-light" 
                                       id="telefono" name="telefono" required
                                       value="<?php echo isset($_POST['telefono']) ? htmlspecialchars($_POST['telefono']) : ''; ?>">
                                <div class="invalid-feedback">
                                    Por favor ingresa un número de teléfono válido.
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="contraseña" class="form-label">Contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control bg-dark border-0 text-light" 
                                       id="contraseña" name="contraseña" required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                <div class="invalid-feedback">
                                    Por favor ingresa una contraseña.
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="contraseña2" class="form-label">Confirmar contraseña</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control bg-dark border-0 text-light" 
                                       id="contraseña2" name="contraseña2" required>
                                <button type="button" class="btn btn-outline-secondary" id="togglePassword2">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                                <div class="invalid-feedback">
                                    Las contraseñas deben coincidir.
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <div class="form-check">
                                <input type="checkbox" class="form-check-input" id="showAdminPass">
                                <label class="form-check-label" for="showAdminPass">¿Eres administrador?</label>
                            </div>
                        </div>

                        <div class="mb-4 d-none" id="adminPassContainer">
                            <label for="adminpass" class="form-label">Clave de administrador</label>
                            <div class="input-group">
                                <span class="input-group-text bg-dark border-0">
                                    <i class="bi bi-shield-lock-fill"></i>
                                </span>
                                <input type="password" class="form-control bg-dark border-0 text-light" 
                                       id="adminpass" name="adminpass">
                                <button type="button" class="btn btn-outline-secondary" id="toggleAdminPass">
                                    <i class="bi bi-eye-fill"></i>
                                </button>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" name="registrar" class="btn btn-primary btn-lg">
                                <i class="bi bi-person-plus-fill me-2"></i>Registrarse
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.logo-register {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

.form-control, .form-select {
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

.input-group-text {
    color: #adb5bd;
}

.btn {
    transition: all 0.3s ease;
}

.btn:hover {
    transform: translateY(-2px);
}

.card {
    transition: all 0.3s ease;
    border: none;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.form-check-input {
    cursor: pointer;
}

#adminPassContainer {
    transition: all 0.3s ease;
}

#adminPassContainer.show {
    opacity: 1;
    transform: translateY(0);
}

.invalid-feedback {
    font-size: 0.875em;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Mostrar/ocultar contraseñas
    function togglePasswordVisibility(inputId, buttonId) {
        const input = document.getElementById(inputId);
        const button = document.getElementById(buttonId);
        
        button.addEventListener('click', function() {
            const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
            input.setAttribute('type', type);
            
            const icon = button.querySelector('i');
            icon.classList.toggle('bi-eye-fill');
            icon.classList.toggle('bi-eye-slash-fill');
        });
    }

    togglePasswordVisibility('contraseña', 'togglePassword');
    togglePasswordVisibility('contraseña2', 'togglePassword2');
    togglePasswordVisibility('adminpass', 'toggleAdminPass');

    // Mostrar/ocultar campo de admin
    const adminCheckbox = document.getElementById('showAdminPass');
    const adminPassContainer = document.getElementById('adminPassContainer');

    adminCheckbox.addEventListener('change', function() {
        if (this.checked) {
            adminPassContainer.classList.remove('d-none');
            setTimeout(() => adminPassContainer.classList.add('show'), 0);
        } else {
            adminPassContainer.classList.remove('show');
            setTimeout(() => {
                adminPassContainer.classList.add('d-none');
                document.getElementById('adminpass').value = '';
            }, 300);
        }
    });

    // Validación de contraseñas iguales
    const form = document.querySelector('form');
    const password1 = document.getElementById('contraseña');
    const password2 = document.getElementById('contraseña2');

    function validatePasswords() {
        if (password1.value !== password2.value) {
            password2.setCustomValidity('Las contraseñas no coinciden');
        } else {
            password2.setCustomValidity('');
        }
    }

    password1.addEventListener('change', validatePasswords);
    password2.addEventListener('input', validatePasswords);

    // Validación del formulario
    form.addEventListener('submit', function(event) {
        if (!this.checkValidity()) {
            event.preventDefault();
            event.stopPropagation();
        }
        validatePasswords();
        this.classList.add('was-validated');
    });

    // Validación del teléfono
    const telefono = document.getElementById('telefono');
    telefono.addEventListener('input', function(e) {
        let value = e.target.value.replace(/\D/g, '');
        if (value.length > 10) {
            value = value.slice(0, 10);
        }
        e.target.value = value;
    });

    // Animación del mensaje de error
    const alertMessage = document.querySelector('.alert-danger');
    if (alertMessage) {
        setTimeout(() => {
            alertMessage.classList.add('fade');
            setTimeout(() => alertMessage.remove(), 500);
        }, 5000);
    }
});
</script>

<?php include_once("../Head_and_foot/registro/foot_registro.php"); ?>