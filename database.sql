-- =====================================================
-- SISTEMA DE INFORMACIÓN WEB - U.E. INGAVI
-- Base de datos MySQL
-- =====================================================
-- TODO: Revisar la optimización de este archivo php
CREATE DATABASE IF NOT EXISTS ue_ingavi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE ue_ingavi;

-- -----------------------------------------------
-- TABLA: administradores
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS administradores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    usuario VARCHAR(50) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    rol ENUM('superadmin','secretaria','docente') DEFAULT 'secretaria',
    activo TINYINT(1) DEFAULT 1,
    ultimo_acceso DATETIME NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: categorias_avisos
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS categorias_avisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(80) NOT NULL,
    color VARCHAR(20) DEFAULT '#2E7D32',
    icono VARCHAR(50) DEFAULT 'bell'
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: avisos
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS avisos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    contenido TEXT NOT NULL,
    categoria_id INT NULL,
    urgente TINYINT(1) DEFAULT 0,
    publicado TINYINT(1) DEFAULT 1,
    imagen VARCHAR(255) NULL,
    admin_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (categoria_id) REFERENCES categorias_avisos(id) ON DELETE SET NULL,
    FOREIGN KEY (admin_id) REFERENCES administradores(id)
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: documentos (Repositorio PDF)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS documentos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre_publico VARCHAR(200) NOT NULL,
    descripcion TEXT NULL,
    categoria ENUM('formularios','reglamentos','utiles','circulares','otros') DEFAULT 'otros',
    ruta_archivo VARCHAR(500) NOT NULL,
    tamanio_kb INT DEFAULT 0,
    descargas INT DEFAULT 0,
    admin_id INT NOT NULL,
    publicado TINYINT(1) DEFAULT 1,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES administradores(id)
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: eventos_calendario
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS eventos_calendario (
    id INT AUTO_INCREMENT PRIMARY KEY,
    titulo VARCHAR(200) NOT NULL,
    descripcion TEXT NULL,
    fecha_inicio DATE NOT NULL,
    fecha_fin DATE NULL,
    tipo ENUM('academico','extracurricular','feriado','examen','reunion') DEFAULT 'academico',
    color VARCHAR(20) DEFAULT '#2E7D32',
    admin_id INT NOT NULL,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (admin_id) REFERENCES administradores(id)
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: contactos (formulario de consultas)
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS contactos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    telefono VARCHAR(20) NULL,
    asunto VARCHAR(200) NOT NULL,
    mensaje TEXT NOT NULL,
    leido TINYINT(1) DEFAULT 0,
    respondido TINYINT(1) DEFAULT 0,
    creado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- -----------------------------------------------
-- TABLA: informacion_institucional
-- -----------------------------------------------
CREATE TABLE IF NOT EXISTS informacion_institucional (
    id INT AUTO_INCREMENT PRIMARY KEY,
    seccion ENUM('mision','vision','historia','valores') NOT NULL UNIQUE,
    contenido LONGTEXT NOT NULL,
    actualizado_en TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- =====================================================
-- DATOS INICIALES
-- =====================================================

-- Admin por defecto: usuario=admin, password=Admin1234
INSERT INTO administradores (nombre, usuario, password_hash, rol) VALUES
('Administrador Principal', 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'superadmin'),
('Secretaria', 'secretaria', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'secretaria');

-- Categorías de avisos
INSERT INTO categorias_avisos (nombre, color, icono) VALUES
('Comunicados', '#2E7D32', 'megaphone'),
('Inscripciones', '#1565C0', 'clipboard'),
('Actividades', '#E65100', 'calendar'),
('Urgente', '#C62828', 'alert-triangle'),
('General', '#37474F', 'info');

-- Información institucional
INSERT INTO informacion_institucional (seccion, contenido) VALUES
('mision', 'Brindar una educación integral, inclusiva y de calidad que forme ciudadanos con valores, competencias y actitudes críticas, capaces de responder a los desafíos de la sociedad del siglo XXI, contribuyendo al desarrollo sostenible de la comunidad de Villa Ingavi y del Estado Plurinacional de Bolivia.'),
('vision', 'Ser una institución educativa líder en la zona sur de El Alto, reconocida por su excelencia académica, su sólida formación en valores, su vínculo con la comunidad y por la calidad de profesionales y ciudadanos que egresa hacia la educación superior y la vida laboral.'),
('historia', 'La Unidad Educativa "Ingavi" surge a la vida institucional el 30 de agosto de 1978 con 25 estudiantes divididos en dos cursos de primaria, en ambientes construidos por iniciativa de la junta de vecinos presidida por el señor Francisco Apaza Apaza, con el apoyo del sub alcalde municipal Miguel Esquivel Aramayo. Actualmente cuenta con 715 estudiantes de ambos sexos organizados en 4 paralelos de 1° a 6° de secundaria, con un plantel de 38 maestros y maestras comprometidos con la formación integral de los jóvenes de la zona Villa Ingavi.'),
('valores', 'Respeto, Responsabilidad, Honestidad, Solidaridad, Excelencia Académica, Identidad Cultural, Compromiso Comunitario.');

-- Avisos de ejemplo
INSERT INTO avisos (titulo, contenido, categoria_id, urgente, admin_id) VALUES
('Inicio de gestión 2026', 'Se comunica a toda la comunidad educativa que el inicio de clases de la gestión 2026 está programado para el día lunes 3 de febrero. Los estudiantes deberán presentarse con su uniforme completo y útiles escolares.', 1, 0, 1),
('Inscripciones abiertas para nuevos estudiantes', 'Se informa que las inscripciones para nuevos estudiantes de nivel primario y secundario están abiertas. Requisitos: certificado de nacimiento, carnet de identidad del estudiante y tutores, fotos carnet y últimas notas.', 2, 1, 1),
('Reunión de padres de familia - Primer trimestre', 'Se convoca a todos los padres de familia y tutores a la reunión general programada para el viernes 28 de febrero a horas 18:00 en el coliseo de la unidad educativa. Asistencia obligatoria.', 3, 0, 1);

-- Eventos de calendario
INSERT INTO eventos_calendario (titulo, descripcion, fecha_inicio, fecha_fin, tipo, color, admin_id) VALUES
('Inicio de clases', 'Primer día de clases gestión 2026', '2026-02-03', NULL, 'academico', '#2E7D32', 1),
('Primer examen trimestral', 'Evaluaciones del primer trimestre', '2026-04-14', '2026-04-18', 'examen', '#E65100', 1),
('Feria de Ciencias', 'Presentación de proyectos científicos', '2026-05-15', '2026-05-16', 'extracurricular', '#1565C0', 1),
('Día del Estudiante', 'Celebración del día del estudiante boliviano', '2026-06-13', NULL, 'feriado', '#C62828', 1),
('Entrega de libretas', 'Entrega de notas primer trimestre', '2026-05-30', NULL, 'academico', '#7B1FA2', 1);

-- Documentos de ejemplo
INSERT INTO documentos (nombre_publico, descripcion, categoria, ruta_archivo, tamanio_kb, admin_id) VALUES
('Lista de útiles escolares 2026', 'Listado oficial de materiales requeridos por grado para la gestión 2026', 'utiles', 'uploads/pdfs/utiles_2026.pdf', 245, 1),
('Reglamento Interno Estudiantil', 'Normas y reglamento de convivencia de la U.E. Ingavi', 'reglamentos', 'uploads/pdfs/reglamento_interno.pdf', 512, 1),
('Formulario de Inscripción 2026', 'Formulario oficial para inscripción de nuevos estudiantes', 'formularios', 'uploads/pdfs/formulario_inscripcion.pdf', 180, 1);
