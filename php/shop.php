<?php
require_once("../Head_and_foot/shop/head_shop.php");
require_once("../include/consultasVideojuegos.php");
$videojuegos = obtenerVideojuegos($conn);
?>

<div class="container py-4">
    <!-- Filtros -->
    <div class="card shadow-lg mb-4">
        <div class="card-header bg-dark border-secondary d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-light">Filtros</h5>
            <button class="btn btn-sm btn-outline-light" id="limpiarFiltros">
                <i class="bi bi-trash"></i> Limpiar filtros
            </button>
        </div>
        <div class="card-body bg-dark-subtle">
            <div class="row g-3">
                <div class="col-md-4">
                    <div class="input-group">
                        <span class="input-group-text bg-dark border-0">
                            <i class="bi bi-search"></i>
                        </span>
                        <input type="text" id="buscarTitulo" class="form-control bg-dark border-0 text-light" 
                               placeholder="Buscar por título...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select id="filtroPlataforma" class="form-select bg-dark border-0 text-light">
                        <option value="">Todas las plataformas</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select id="filtroGenero" class="form-select bg-dark border-0 text-light">
                        <option value="">Todos los géneros</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <select id="filtroEstado" class="form-select bg-dark border-0 text-light">
                        <option value="">Todos</option>
                        <option value="1">Disponibles</option>
                        <option value="0">Alquilados</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- Catálogo de Juegos -->
    <div class="card shadow-lg mb-4">
        <div class="card-header bg-dark border-secondary d-flex justify-content-between align-items-center">
            <h5 class="card-title mb-0 text-light">
                <i class="bi bi-controller me-2"></i>
                Catálogo de Videojuegos
            </h5>
            <a href="../index.php" class="btn btn-outline-danger">
                <i class="bi bi-arrow-left"></i> Cerrar Sesion
            </a>
        </div>
        <div class="card-body bg-dark-subtle">
            <?php if (!empty($videojuegos)): ?>
                <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 g-4" id="catalogoJuegos">
                    <?php foreach ($videojuegos as $videojuego): 
                        $estado = $videojuego['estado'] ? 
                            '<span class="badge bg-success">Disponible</span>' : 
                            '<span class="badge bg-warning text-dark">Alquilado</span>';
                    ?>
                        <div class="col game-item">
                            <div class="card h-100 game-card">
                                <div class="position-relative">
                                    <div class="position-absolute top-0 start-0 m-2 game-badge">
                                        <?= $estado ?>
                                    </div>
                                    <div class="position-absolute top-0 end-0 m-2 game-badge">
                                        <span class="badge bg-primary"><?= htmlspecialchars($videojuego['plataforma']) ?></span>
                                    </div>
                                    <div class="game-image-container">
                                        <?php if (!empty($videojuego['imagen'])): ?>
                                            <img src="../uploads/games/<?= htmlspecialchars($videojuego['imagen']) ?>" 
                                                 class="card-img-top game-image" 
                                                 alt="<?= htmlspecialchars($videojuego['titulo']) ?>">
                                        <?php else: ?>
                                            <img src="../assets/img/game-placeholder.jpg" 
                                                 class="card-img-top game-image" 
                                                 alt="Sin imagen">
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title text-truncate">
                                        <?= htmlspecialchars($videojuego['titulo']) ?>
                                    </h5>
                                    <p class="card-text">
                                        <i class="bi bi-joystick me-2"></i>
                                        <span><?= htmlspecialchars($videojuego['genero']) ?></span>
                                    </p>
                                </div>
                                <div class="card-footer bg-dark border-0">
                                    <?php if ($videojuego['estado']): ?>
                                        <a href='carrito/carritoVideojuego.php?id=<?= $videojuego['id'] ?>' 
                                           class='btn btn-primary w-100'>
                                            <i class='bi bi-cart-plus me-2'></i>Alquilar
                                        </a>
                                    <?php else: ?>
                                        <button class='btn btn-secondary w-100' disabled>
                                            <i class='bi bi-x-circle me-2'></i>No disponible
                                        </button>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-info">
                    <i class="bi bi-info-circle me-2"></i>
                    No hay juegos disponibles en este momento.
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<style>
.game-card {
    transition: transform 0.3s ease;
    border: none;
}

.game-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 10px 20px rgba(0,0,0,0.2);
}

.game-image-container {
    height: 300px;
    overflow: hidden;
    background-color: #0f0f0f;
    border-radius: 8px 8px 0 0;
}

.game-image {
    width: 100%;
    height: 100%;
    object-fit: cover;
    transition: transform 0.3s ease;
}

.game-card:hover .game-image {
    transform: scale(1.05);
}

.game-badge {
    z-index: 2;
}

.form-control, .form-select {
    transition: all 0.3s ease;
}

.form-control:focus, .form-select:focus {
    box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
}

@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.game-item {
    animation: fadeIn 0.5s ease-out forwards;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Referencias a elementos
    const buscarTitulo = document.getElementById('buscarTitulo');
    const filtroPlataforma = document.getElementById('filtroPlataforma');
    const filtroGenero = document.getElementById('filtroGenero');
    const filtroEstado = document.getElementById('filtroEstado');
    const gameItems = document.querySelectorAll('.game-item');

    // Recopilar valores únicos para los filtros
    const plataformas = new Set();
    const generos = new Set();

    gameItems.forEach(item => {
        const plataformaBadge = item.querySelector('.badge.bg-primary');
        const generoText = item.querySelector('.bi-joystick').nextElementSibling;
        
        if (plataformaBadge) {
            plataformas.add(plataformaBadge.textContent.trim());
        }
        if (generoText) {
            generos.add(generoText.textContent.trim());
        }
    });

    // Llenar los selectores
    plataformas.forEach(plataforma => {
        const option = new Option(plataforma, plataforma);
        filtroPlataforma.add(option);
    });

    generos.forEach(genero => {
        const option = new Option(genero, genero);
        filtroGenero.add(option);
    });

    // Función de filtrado
    function filtrarJuegos() {
        const busqueda = buscarTitulo.value.toLowerCase();
        const plataformaSeleccionada = filtroPlataforma.value;
        const generoSeleccionado = filtroGenero.value;
        const estadoSeleccionado = filtroEstado.value;

        gameItems.forEach(item => {
            const titulo = item.querySelector('.card-title').textContent.toLowerCase();
            const plataforma = item.querySelector('.badge.bg-primary').textContent.trim();
            const genero = item.querySelector('.bi-joystick').nextElementSibling.textContent.trim();
            const disponible = item.querySelector('.badge.bg-success') ? '1' : '0';

            const cumpleBusqueda = titulo.includes(busqueda);
            const cumplePlataforma = !plataformaSeleccionada || plataforma === plataformaSeleccionada;
            const cumpleGenero = !generoSeleccionado || genero === generoSeleccionado;
            const cumpleEstado = !estadoSeleccionado || disponible === estadoSeleccionado;

            item.style.display = 
                cumpleBusqueda && 
                cumplePlataforma && 
                cumpleGenero && 
                cumpleEstado ? '' : 'none';
        });
    }

    // Event listeners
    buscarTitulo.addEventListener('input', filtrarJuegos);
    filtroPlataforma.addEventListener('change', filtrarJuegos);
    filtroGenero.addEventListener('change', filtrarJuegos);
    filtroEstado.addEventListener('change', filtrarJuegos);

    // Limpiar filtros
    document.getElementById('limpiarFiltros').addEventListener('click', function() {
        buscarTitulo.value = '';
        filtroPlataforma.value = '';
        filtroGenero.value = '';
        filtroEstado.value = '';
        gameItems.forEach(item => item.style.display = '');
    });
});
</script>

<?php require_once("../Head_and_foot/shop/foot_shop.php"); ?>