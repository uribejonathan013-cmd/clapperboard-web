CREATE DATABASE IF NOT EXISTS db_sistema_u4
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;

USE db_sistema_u4;

DROP TABLE IF EXISTS productos;

CREATE TABLE IF NOT EXISTS resenas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pelicula VARCHAR(150) NOT NULL,
    calificacion DECIMAL(2, 1) NOT NULL,
    descripcion TEXT NOT NULL,
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Registro inicial de prueba
INSERT INTO resenas (pelicula, calificacion, descripcion) 
VALUES ('Dune: Parte Dos', 5.0, 'Excelente fotografía, sonido envolvente y una historia épica.');