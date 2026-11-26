CREATE DATABASE IF NOT EXISTS aula_virtual CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE aula_virtual;

-- Tabla de Usuarios (Roles: admin, profesor, estudiante)
CREATE TABLE usuarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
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

-- Usuarios de prueba (Contraseña para todos: 123456)
INSERT INTO usuarios (nombre, email, password, rol) VALUES 
('Administrador Sistema', 'admin@escuela.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin'),
('Prof. Carlos Pérez', 'profesor@escuela.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'profesor'),
('Ana Gómez (Estudiante)', 'estudiante@escuela.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'estudiante');
