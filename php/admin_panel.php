<?php 
include_once ("../Head_and_foot/admin/head_admin.php"); 
include_once ("../include/consultasUsuarios.php");
?>

<div class="container-fluid">
    <!-- Header con Logo -->
    <div class="row mb-4">
        <div class="col-12 bg-dark-subtle p-4 text-center position-relative">
            <img src="https://cdn-icons-png.flaticon.com/512/8798/8798157.png" 
                 alt="Logo" 
                 class="logo-admin mb-2"
                 style="width: 60px; height: 60px;">
            <h2 class="fw-bold mb-1">Panel de Administración</h2>
            <p class="text-muted">Bienvenido, <?php echo htmlspecialchars($_SESSION['usuario']); ?>!</p>
            <a href="../index.php" class="btn btn-outline-danger position-absolute top-0 start-0 m-4">
                <i class="bi bi-arrow-left"></i> Cerrar Sesión
            </a>
        </div>
    </div>

    <!-- Dashboard Stats -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Total Juegos</h6>
                            <h2 class="mt-2 mb-0"><?php echo count($videojuegos); ?></h2>
                        </div>
                        <i class="bi bi-controller fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Disponibles</h6>
                            <h2 class="mt-2 mb-0"><?php echo count(array_filter($videojuegos, function($v) { return $v['estado'] == 1; })); ?></h2>
                        </div>
                        <i class="bi bi-check-circle fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Alquilados</h6>
                            <h2 class="mt-2 mb-0"><?php echo count(array_filter($videojuegos, function($v) { return $v['estado'] == 0; })); ?></h2>
                        </div>
                        <i class="bi bi-clock-history fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="card-title mb-0">Usuarios</h6>
                            <h2 class="mt-2 mb-0"><?php echo count($usuarios); ?></h2>
                        </div>
                        <i class="bi bi-people fs-1 opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Mensajes del Sistema -->
    <?php if (isset($_GET['mensaje'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            <?php
                switch($_GET['mensaje']) {
                    case 'eliminado':
                        echo "Videojuego eliminado correctamente.";
                        break;
                    case 'registrado':
                        echo "Videojuego registrado correctamente.";
                        break;
                    case 'actualizado':
                        echo "Videojuego actualizado correctamente.";
                        break;
                }
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <?php if (isset($_GET['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <?= htmlspecialchars($_GET['error']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <!-- Formulario de Registro -->
        <div class="col-md-4 mb-4">
            <div class="card shadow-lg">
                <div class="card-header bg-dark border-secondary">
                    <h5 class="card-title mb-0 text-light">
                        <i class="bi bi-plus-circle me-2"></i>
                        Registrar Videojuego
                    </h5>
                </div>
                <div class="card-body bg-dark-subtle">
                    <?php if ($mensaje) echo "<div class='alert alert-success'>$mensaje</div>"; ?>
                    <form method="POST" action="./admin_panel.php" enctype="multipart/form-data">
                        <div class="mb-3">
                            <label for="titulo" class="form-label">Título</label>
                            <input type="text" class="form-control bg-dark text-light border-0" id="titulo" name="titulo" required>
                        </div>
                        
                        <div class="mb-3">
                            <label for="plataforma" class="form-label">Plataforma</label>
                            <select class="form-select bg-dark text-light border-0" id="plataforma" name="plataforma" required>
                                <option value="">Seleccionar plataforma</option>
                                <option value="PS4">PlayStation 4</option>
                                <option value="PS5">PlayStation 5</option>
                                <option value="XBOX">Xbox Series</option>
                                <option value="PC">PC</option>
                                <option value="SWITCH">Nintendo Switch</option>
                            </select>
                        </div>
                        
                        <div class="mb-3">
                            <label for="genero" class="form-label">Género</label>
                            <select class="form-select bg-dark text-light border-0" id="genero" name="genero" required>
                                <option value="">Seleccionar género</option>
                                <option value="Acción">Acción</option>
                                <option value="Aventura">Aventura</option>
                                <option value="RPG">RPG</option>
                                <option value="Deportes">Deportes</option>
                                <option value="Estrategia">Estrategia</option>
                                <option value="Shooter">Shooter</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="imagen" class="form-label">Imagen del Juego</label>
                            <input type="file" class="form-control bg-dark text-light border-0" id="imagen" name="imagen" accept="image/*" required>
                            <div class="form-text">Formatos: JPG, PNG. Máx: 2MB</div>
                        </div>

                        <div class="d-grid">
                            <button type="submit" name="registrar_videojuego" class="btn btn-primary">
                                <i class="bi bi-plus-circle-fill me-2"></i>
                                Registrar Videojuego
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Lista de Videojuegos -->
        <div class="col-md-8 mb-4">
            <div class="card shadow-lg">
                <div class="card-header bg-dark border-secondary d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0 text-light">
                        <i class="bi bi-controller me-2"></i>
                        Catálogo de Videojuegos
                    </h5>
                    <input type="text" id="buscarJuego" class="form-control bg-dark text-light border-0 w-auto" 
                           placeholder="Buscar juego...">
                </div>
                <div class="card-body bg-dark-subtle">
                    <?php if (!empty($videojuegos)): ?>
                        <div class="table-responsive">
                            <table class="table table-dark table-striped table-hover align-middle">
                                <thead>
                                    <tr>
                                        <th>Imagen</th>
                                        <th>Título</th>
                                        <th>Plataforma</th>
                                        <th>Género</th>
                                        <th>Estado</th>
                                        <th>Acciones</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($videojuegos as $videojuego): ?>
                                        <tr>
                                            <td>
                                                <?php if (!empty($videojuego['imagen']) && file_exists("../uploads/games/" . $videojuego['imagen'])): ?>
                                                    <img src="../uploads/games/<?= htmlspecialchars($videojuego['imagen']) ?>" 
                                                         class="rounded" 
                                                         alt="<?= htmlspecialchars($videojuego['titulo']) ?>"
                                                         style="height: 50px; width: 50px; object-fit: cover;">
                                                <?php else: ?>
                                                    <img src="../assets/img/game-placeholder.jpg" 
                                                         class="rounded"
                                                         alt="Sin imagen"
                                                         style="height: 50px; width: 50px; object-fit: cover;">
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-nowrap"><?= htmlspecialchars($videojuego['titulo']) ?></td>
                                            <td>
                                                <span class="badge bg-primary">
                                                    <?= htmlspecialchars($videojuego['plataforma']) ?>
                                                </span>
                                            </td>
                                            <td><?= htmlspecialchars($videojuego['genero']) ?></td>
                                            <td>
                                                <?php if ($videojuego['estado']): ?>
                                                    <span class="badge bg-success">Disponible</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Alquilado</span>
                                                <?php endif; ?>
                                            </td>
                                            <td>
                                                <div class="btn-group">
                                                    <a href='editar/editarVideojuego.php?id=<?= $videojuego['id'] ?>' 
                                                       class='btn btn-sm btn-outline-info'
                                                       data-bs-toggle="tooltip" 
                                                       title="Editar">
                                                        <i class="bi bi-pencil"></i>
                                                    </a>
                                                    <a href='eliminar/eliminarVideojuego.php?id=<?= $videojuego['id'] ?>' 
                                                       class='btn btn-sm btn-outline-danger'
                                                       onclick="return confirm('¿Estás seguro de que deseas eliminar <?= htmlspecialchars($videojuego['titulo']) ?>?');"
                                                       data-bs-toggle="tooltip" 
                                                       title="Eliminar">
                                                        <i class="bi bi-trash"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="alert alert-info">
                            <i class="bi bi-info-circle me-2"></i>
                            No hay juegos registrados.
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Lista de Usuarios -->
    <div class="card shadow-lg mb-4">
        <div class="card-header bg-dark border-secondary d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-light">
                <i class="bi bi-people me-2"></i>
                Usuarios Registrados
            </h5>
            <input type="text" id="buscarUsuario" class="form-control bg-dark text-light border-0 w-auto" 
                   placeholder="Buscar usuario...">
        </div>
        <div class="card-body bg-dark-subtle">
            <?php if (!empty($usuarios)): ?>
                <div class="table-responsive">
                    <table class="table table-dark table-striped table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Usuario</th>
                                <th>Nombre</th>
                                <th>Apellido</th>
                                <th>Email</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usuarios as $usuario): ?>
                                <tr>
                                    <td><?= htmlspecialchars($usuario['id']) ?></td>
                                    <td><?= htmlspecialchars($usuario['usuario']) ?></td>
                                    <td><?= htmlspecialchars($usuario['nombre']) ?></td>
                                    <td><?= htmlspecialchars($usuario['apellido']) ?></td>
                                    <td><?= htmlspecialchars($usuario['email']) ?></td>

                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No hay usuarios registrados.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* Animaciones y estilos para el panel de administración */
.logo-admin {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
    100% { transform: translateY(0px); }
}

/* Estilos para las cards de estadísticas */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

/* Estilos para los inputs */
.form-control, .form-select {
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    background-color: #2b3035 !important;
}

/* Estilos para las tablas */
.table {
    margin-bottom: 0;
}

.table th {
    border-top: none;
    text-transform: uppercase;
    font-size: 0.85rem;
    font-weight: 600;
}

.table td {
    vertical-align: middle;
}

/* Estilos para los badges */
.badge {
    padding: 0.5em 0.8em;
    font-weight: 500;
}

/* Estilos para los botones de acción */
.btn-group .btn {
    transition: all 0.2s ease;
}

.btn-group .btn:hover {
    transform: translateY(-2px);
}

/* Estilos para el buscador */
#buscarJuego, #buscarUsuario {
    min-width: 200px;
    background-color: rgba(0,0,0,0.2) !important;
}

/* Estilos para las imágenes en la tabla */
.table img {
    transition: transform 0.3s ease;
}

.table img:hover {
    transform: scale(1.1);
}

/* Efecto para filas de la tabla */
.table tbody tr {
    transition: transform 0.2s ease;
}

.table tbody tr:hover {
    transform: scale(1.01);
    background-color: rgba(255,255,255,0.1) !important;
}

/* Estilo para los iconos en las cards de estadísticas */
.card .bi {
    transition: transform 0.3s ease;
}

.card:hover .bi {
    transform: scale(1.1);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Inicializar tooltips de Bootstrap
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Función de búsqueda para juegos
    const buscarJuego = document.getElementById('buscarJuego');
    if (buscarJuego) {
        buscarJuego.addEventListener('input', function(e) {
            const busqueda = e.target.value.toLowerCase();
            const tabla = document.querySelector('table');
            const filas = tabla.querySelectorAll('tbody tr');

            filas.forEach(fila => {
                const titulo = fila.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const plataforma = fila.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const genero = fila.querySelector('td:nth-child(4)').textContent.toLowerCase();

                if (titulo.includes(busqueda) || 
                    plataforma.includes(busqueda) || 
                    genero.includes(busqueda)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    }

    // Función de búsqueda para usuarios
    const buscarUsuario = document.getElementById('buscarUsuario');
    if (buscarUsuario) {
        buscarUsuario.addEventListener('input', function(e) {
            const busqueda = e.target.value.toLowerCase();
            const tabla = buscarUsuario.closest('.card').querySelector('table');
            const filas = tabla.querySelectorAll('tbody tr');

            filas.forEach(fila => {
                const usuario = fila.querySelector('td:nth-child(2)').textContent.toLowerCase();
                const nombre = fila.querySelector('td:nth-child(3)').textContent.toLowerCase();
                const email = fila.querySelector('td:nth-child(5)').textContent.toLowerCase();

                if (usuario.includes(busqueda) || 
                    nombre.includes(busqueda) || 
                    email.includes(busqueda)) {
                    fila.style.display = '';
                } else {
                    fila.style.display = 'none';
                }
            });
        });
    }

    // Animación para las cards de estadísticas
    const stats = document.querySelectorAll('.card h2');
    stats.forEach(stat => {
        const valor = parseInt(stat.textContent);
        let contador = 0;
        const incremento = valor / 20;
        const duracion = 1000; // 1 segundo
        const intervalo = duracion / 20;

        const animacion = setInterval(() => {
            contador += incremento;
            if (contador >= valor) {
                stat.textContent = valor;
                clearInterval(animacion);
            } else {
                stat.textContent = Math.floor(contador);
            }
        }, intervalo);
    });
});
</script>

<?php include_once ("../Head_and_foot/admin/foot_admin.php"); ?>