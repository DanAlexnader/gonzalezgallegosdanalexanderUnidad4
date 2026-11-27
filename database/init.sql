CREATE DATABASE IF NOT EXISTS sportzone;
USE sportzone;

CREATE TABLE equipos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL UNIQUE,
    entrenador VARCHAR(100) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    fecha_registro TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE partidos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    equipo_local INT NOT NULL,
    equipo_visitante INT NOT NULL,
    fecha DATETIME NOT NULL,
    estadio VARCHAR(150) NOT NULL,
    goles_local INT DEFAULT NULL,
    goles_visitante INT DEFAULT NULL,
    estado ENUM('Pendiente', 'Finalizado') DEFAULT 'Pendiente',
    FOREIGN KEY (equipo_local) REFERENCES equipos(id),
    FOREIGN KEY (equipo_visitante) REFERENCES equipos(id),
    CHECK (equipo_local <> equipo_visitante)
);

INSERT INTO equipos (nombre, entrenador, ciudad)
VALUES
('Tigres UTC', 'Carlos Martinez', 'Ramos Arizpe'),
('Halcones FC', 'Luis Garcia', 'Saltillo'),
('Titanes FC', 'Jorge Lopez', 'Monterrey'),
('Leones FC', 'Miguel Torres', 'Arteaga');