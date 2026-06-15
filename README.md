# 🏫 Sistema Web U.E. Ingavi
## Guía de Instalación en XAMPP

---

## ✅ Requisitos
- XAMPP con PHP 7.4+ y MySQL 5.7+
- Navegador moderno

---

## 🚀 Pasos de instalación

### 1. Copiar el proyecto
Copia la carpeta `ue-ingavi` dentro de:
```
C:\xampp\htdocs\ue-ingavi\
```

### 2. Crear la base de datos
1. Abre XAMPP y activa **Apache** y **MySQL**
2. Entra a `http://localhost/phpmyadmin`
3. Crea una base de datos llamada **`ue_ingavi`**
   - Clic en "Nueva" → Nombre: `ue_ingavi` → Cotejamiento: `utf8mb4_unicode_ci` → Crear
4. Selecciona la BD `ue_ingavi` → pestaña **Importar**
5. Selecciona el archivo `database.sql` → Ejecutar

### 3. Verificar configuración
Abre `includes/config.php` y verifica:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'ue_ingavi');
define('DB_USER', 'root');   // Tu usuario MySQL (root por defecto en XAMPP)
define('DB_PASS', '');        // Tu contraseña MySQL (vacía por defecto en XAMPP)
```

### 4. Permisos de subida de archivos
Asegúrate que la carpeta tenga permisos de escritura:
```
C:\xampp\htdocs\ue-ingavi\assets\uploads\pdfs\
```
En Windows con XAMPP esto es automático.

### 5. Acceder al sistema
- **Sitio público:** http://localhost/ue-ingavi/
- **Panel admin:** http://localhost/ue-ingavi/admin/login.php

---

## 🔑 Credenciales de acceso
| Usuario | Contraseña | Rol |
|---------|-----------|-----|
| `admin` | `password` | Super Admin |
| `secretaria` | `password` | Secretaría |

> ⚠️ **Cambia las contraseñas después del primer acceso** desde el panel Admin → Usuarios.

---

## 📁 Estructura del proyecto
```
ue-ingavi/
├── index.php              # Página principal
├── avisos.php             # Lista de avisos
├── aviso.php              # Detalle de aviso
├── institucional.php      # Información institucional
├── calendario.php         # Calendario escolar
├── documentos.php         # Repositorio de documentos
├── contacto.php           # Formulario de contacto
├── database.sql           # Script de base de datos
│
├── includes/
│   ├── config.php         # Configuración y conexión BD
│   ├── auth.php           # Funciones de autenticación
│   ├── header.php         # Cabecera del sitio público
│   └── footer.php         # Pie de página
│
├── admin/
│   ├── login.php          # Acceso admin
│   ├── logout.php         # Cerrar sesión
│   ├── dashboard.php      # Panel principal
│   ├── avisos.php         # CRUD avisos
│   ├── documentos.php     # CRUD documentos + subida PDF
│   ├── calendario.php     # CRUD eventos
│   ├── institucional.php  # Editar misión/visión/historia/valores
│   ├── contactos.php      # Gestión de consultas
│   └── usuarios.php       # Gestión de usuarios admin
│
└── assets/
    ├── css/style.css      # Estilos principales (verde/blanco)
    └── uploads/pdfs/      # Archivos PDF subidos
```

---

## ✨ Funcionalidades del sistema

### Sitio público
- ✅ Página principal con avisos recientes y eventos próximos
- ✅ Buscador de avisos en tiempo real
- ✅ Detalle de cada aviso
- ✅ Información institucional (Misión, Visión, Historia, Valores)
- ✅ Calendario escolar navegable por mes
- ✅ Repositorio de documentos con descarga y contador
- ✅ Formulario de contacto con validación

### Panel administrativo
- ✅ Login seguro con sesiones PHP
- ✅ Dashboard con estadísticas reales
- ✅ CRUD completo de avisos (crear/editar/eliminar/publicar/archivar)
- ✅ CRUD completo de documentos con subida de PDF
- ✅ CRUD completo de eventos del calendario
- ✅ Editor de información institucional por sección
- ✅ Gestión de consultas de contacto (leer/marcar/responder/eliminar)
- ✅ Gestión de usuarios administradores (solo superadmin)

---

## 🛡️ Seguridad implementada
- Contraseñas hasheadas con `password_hash()` (bcrypt)
- Sesiones con regeneración periódica de ID
- Validación y sanitización de entradas con PDO prepared statements
- Protección contra XSS con `htmlspecialchars()`
- Validación de tipo y tamaño en subida de archivos
- Control de acceso por rol (superadmin/secretaria/docente)
