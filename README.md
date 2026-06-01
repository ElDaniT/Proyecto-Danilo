# Proyecto Danilo Tonato

Sitio web personal y portafolio para `Danilo Tonato`, construido como un proyecto web en PHP con diseño responsivo y conexión a base de datos MySQL.

## Descripción

Este proyecto es una página web corporativa/personal que incluye:

- **Página de inicio** (`index.php`) con presentación del autor.
- **Sección "Sobre mí"** (`perfil.php`) con biografía, datos rápidos y pasiones.
- **Catálogo dinámico** (`catalogo.php`) que carga productos desde MySQL y permite filtrar por categoría con JavaScript.
- **Formulario de contacto** (`contacto.php`) que valida datos y guarda mensajes en la base de datos.
- Uso de **plantillas compartidas** en `include/header.php` y `include/footer.php`.
- Estilos globales en `css/style.css` y fuentes/iconos externos.

## Tecnologías usadas

- PHP
- MySQL / MariaDB
- HTML5
- CSS3
- JavaScript básico para filtrado
- Font Awesome para íconos

## Estructura del proyecto

- `index.php` - Página principal.
- `perfil.php` - Página de presentación personal.
- `catalogo.php` - Muestra productos cargados desde la BD.
- `contacto.php` - Formulario de contacto con envío a la BD.
- `db.php` - Configuración de conexión MySQL.
- `css/style.css` - Estilos del sitio.
- `img/` - Imágenes usadas en el proyecto.
- `include/header.php` - Cabecera y navegación.
- `include/footer.php` - Pie de página.

## Base de datos

La configuración de conexión está en `include/db.php`:

- Host: `localhost`
- Puerto: `3306`
- Usuario: `root`
- Contraseña: `` (vacía)
- Base de datos: `proyecto_danilo`

### Tablas esperadas

#### Tabla `productos`

Se usa en `catalogo.php` para listar productos:

- `id` (INT)
- `nombre` (VARCHAR)
- `descripcion` (TEXT)
- `categoria` (VARCHAR)
- `precio` (DECIMAL)
- `imagen` (VARCHAR) - URL o ruta de imagen

Ejemplo de creación:

```sql
CREATE TABLE productos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(255) NOT NULL,
  descripcion TEXT NOT NULL,
  categoria VARCHAR(100) NOT NULL,
  precio DECIMAL(10,2) NOT NULL,
  imagen VARCHAR(255) NOT NULL
);
```

#### Tabla `contactos`

Se usa en `contacto.php` para guardar mensajes:

- `id` (INT)
- `nombre` (VARCHAR)
- `correo` (VARCHAR)
- `mensaje` (TEXT)
- `fecha` (TIMESTAMP) opcional

Ejemplo de creación:

```sql
CREATE TABLE contactos (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  mensaje TEXT NOT NULL,
  fecha TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
```

## Instalación y configuración

1. Copiar la carpeta del proyecto a `htdocs` de XAMPP: `c:\xampp\htdocs\proyecto_danilo`
2. Iniciar Apache y MySQL desde el panel de XAMPP.
3. Crear la base de datos `proyecto_danilo` en phpMyAdmin o desde terminal.
4. Crear las tablas `productos` y `contactos` según los ejemplos anteriores.
5. Asegurarse de que la conexión en `include/db.php` coincide con los datos del servidor.
6. Abrir el navegador en:
   - `http://localhost/proyecto_danilo/index.php`

## Cómo funciona cada página

- `index.php`
  - Muestra la portada personal con nombre, título y botones de navegación.

- `perfil.php`
  - Incluye información biográfica, datos rápidos y pasiones.

- `catalogo.php`
  - Realiza una consulta a MySQL y muestra los productos en tarjetas.
  - Incluye filtro de categorías con JavaScript para mostrar/ocultar productos.

- `contacto.php`
  - Recibe datos del formulario por `POST`.
  - Valida campos vacíos y formato de correo.
  - Inserta el mensaje en la tabla `contactos`.

## Personalización

Puedes personalizar el proyecto fácilmente:

- Cambiar el contenido de `perfil.php` con tu biografía.
- Actualizar productos en la base de datos para que aparezcan en el catálogo.
- Reemplazar imágenes en `img/` o modificar las URLs de productos.
- Ajustar estilos en `css/style.css`.

## Notas importantes

- `catalogo.php` y `contacto.php` usan conexión a base de datos; el servidor MySQL debe estar activo.
- El formulario de contacto tiene validación en PHP y HTML5, pero no incluye protección CSRF.
- Si cambias el usuario/contraseña de MySQL, actualiza `include/db.php`.

## Próximas mejoras sugeridas

- Añadir página de administración para gestionar productos.
- Crear una vista de mensajes recibidos.
- Agregar sistema de autenticación para editar contenido.
- Implementar carga de imágenes segura desde el backend.

## 🌐 Enlace al hosting
> 🔗 http://daniloti.infinityfree.me/index.php

## 🐙 Repositorio GitHub
> https://github.com/ElDaniT/Proyecto-Danilo

**Danilo Tonato**  
Estudiante de Ingeniería en Tecnologías de la Información — 6to Semestre  
Quito, Ecuador — 2026