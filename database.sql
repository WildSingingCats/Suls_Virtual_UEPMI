CREATE DATABASE IF NOT EXISTS aula_virtual CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aula_virtual;

-- Tabla de Usuarios (Roles: admin, profesor, estudiante) usando Cédula
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    cedula VARCHAR(20) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    rol ENUM('admin', 'profesor', 'estudiante') NOT NULL
);

-- Tabla de Cursos
CREATE TABLE cursos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    profesor_id INT,
    estado ENUM('abierto', 'cerrado') DEFAULT 'abierto',
    FOREIGN KEY (profesor_id) REFERENCES usuarios(id) ON DELETE SET NULL
);

-- Tabla de Materiales, Evaluaciones y Tareas creadas por el Profesor
CREATE TABLE actividades (
    id INT AUTO_INCREMENT PRIMARY KEY,
    curso_id INT NOT NULL,
    titulo VARCHAR(150) NOT NULL,
    tipo ENUM('material', 'tarea', 'evaluacion') NOT NULL,
    descripcion TEXT,
    archivo_ruta VARCHAR(255),
    fecha_creacion TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (curso_id) REFERENCES cursos(id) ON DELETE CASCADE
);

-- Tabla de Entregas y Calificaciones de los Estudiantes
CREATE TABLE entregas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    actividad_id INT NOT NULL,
    estudiante_id INT NOT NULL,
    archivo_ruta VARCHAR(255) NOT NULL,
    calificacion DECIMAL(4,2) DEFAULT NULL,
    comentario_profesor TEXT,
    fecha_entrega TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (actividad_id) REFERENCES actividades(id) ON DELETE CASCADE,
    FOREIGN KEY (estudiante_id) REFERENCES usuarios(id) ON DELETE CASCADE
);

-- Usuarios iniciales de prueba (Contraseña para todos: 123456)
INSERT INTO usuarios (nombre, cedula, password, rol) VALUES 
('Administrador Sistema', '10000001', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1L1F4/8.iM5P4j4C1I4l8oY.uG9D.W2', 'admin'),
('Prof. Carlos Pérez', '20000002', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1L1F4/8.iM5P4j4C1I4l8oY.uG9D.W2', 'profesor'),
('Ana Gómez (Estudiante)', '30000003', '$2y$10$e0MYzXyjpJS7Pd0RVvHwHe1L1F4/8.iM5P4j4C1I4l8oY.uG9D.W2', 'estudiante');
