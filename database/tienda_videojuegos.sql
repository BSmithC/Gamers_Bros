-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.27-MariaDB-log - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para tienda_videojuegos
CREATE DATABASE IF NOT EXISTS tienda_video_juegos /*!40100 DEFAULT CHARACTER SET utf8 COLLATE utf8_general_ci */; USE tienda_video_juegos;

-- Volcando estructura para tabla tienda_videojuegos.alquileres
CREATE TABLE IF NOT EXISTS alquileres (
    id INT(11) NOT NULL AUTO_INCREMENT,
    id_cliente INT(11) DEFAULT NULL,
    id_videojuego INT(11) DEFAULT NULL,
    fecha_devolucion DATE DEFAULT NULL, PRIMARY KEY (id), KEY id_cliente (id_cliente), KEY id_videojuego (id_videojuego), CONSTRAINT alquileres_ibfk_1 FOREIGN KEY (id_cliente) REFERENCES clientes (id), CONSTRAINT alquileres_ibfk_2 FOREIGN KEY (id_videojuego) REFERENCES videojuegos (id)
    fecha_alquiler DATE DEFAULT NULL,
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Volcando datos para la tabla tienda_videojuegos.alquileres: ~0 rows (aproximadamente)

-- Volcando estructura para tabla tienda_videojuegos.clientes
CREATE TABLE IF NOT EXISTS clientes (
    id INT(11) NOT NULL AUTO_INCREMENT,
    nombre VARCHAR(50) DEFAULT NULL,
    apellido VARCHAR(50) DEFAULT NULL,
    email VARCHAR(100) DEFAULT NULL,
    telefono VARCHAR(15) DEFAULT NULL, PRIMARY KEY (id), UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Volcando datos para la tabla tienda_videojuegos.clientes: ~0 rows (aproximadamente)

-- Volcando estructura para tabla tienda_videojuegos.usuarios
    CREATE TABLE IF NOT EXISTS usuarios (
    id INT(11) NOT NULL AUTO_INCREMENT,
    usuario VARCHAR(50) DEFAULT NULL,
    password VARCHAR(255) DEFAULT NULL,
    rol ENUM('admin','cliente') DEFAULT 'cliente', PRIMARY KEY (id), UNIQUE KEY usuario (usuario)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Volcando datos para la tabla tienda_videojuegos.usuarios: ~0 rows (aproximadamente)

-- Volcando estructura para tabla tienda_videojuegos.videojuegos
CREATE TABLE IF NOT EXISTS videojuegos (
    id INT(11) NOT NULL AUTO_INCREMENT,
    titulo VARCHAR(100) DEFAULT NULL,
    plataforma VARCHAR(50) DEFAULT NULL,
    genero VARCHAR(50) DEFAULT NULL,
    estado ENUM('disponible','alquilado') DEFAULT 'disponible', PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

-- Volcando datos para la tabla tienda_videojuegos.videojuegos: ~0 rows (aproximadamente)

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
ttienda_videojuegosienda_video_juegos