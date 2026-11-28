# City Farmac · Instancia 2: Base de datos y ABM

Proyecto de **Producción Web · Análisis de Sistemas** (Da Vinci). Continuación de la Instancia 1: template y vistas del sitio público y del panel administrativo.

- **Integrantes:** Sergio Omar Trujillo Quiroz y Marcelo Tremari
- **Repositorio:** https://github.com/Ma-Tr3/CityFarmac
- **Tecnologías:** PHP 8+, PDO, MySQL/MariaDB, HTML5, CSS3 y JavaScript.

## Alcance

La segunda instancia incorpora persistencia SQL para categorías, marcas, productos y comentarios, con operaciones de administración y consulta del catálogo. El registro, inicio de sesión, usuarios y perfiles conservan el almacenamiento JSON de la primera instancia (`upload/datos/cityfarmac.json`). No forman parte del esquema SQL actual.

## Instalación y ejecución

1. Copiar la carpeta del proyecto dentro de `htdocs` (Mac: `/Applications/XAMPP/xamppfiles/htdocs`).
2. Iniciar Apache y MySQL en XAMPP.
3. Abrir `http://localhost/phpmyadmin/`, seleccionar Importar y cargar `sql/CityFarmac_tp2.sql` en una instalación nueva. El script crea la base `cityfarmac` y carga datos de ejemplo. No volver a importarlo sobre tablas existentes sin revisar los datos.
4. Revisar `config/conexion.php`: host `127.0.0.1`, puerto predeterminado del código `3307`, base `cityfarmac`, usuario `root` y contraseña vacía. Si MySQL usa el puerto habitual `3306`, ajustar el puerto en el archivo o mediante `DB_PORT`. También admite `DB_HOST`, `DB_NAME`, `DB_USER` y `DB_PASSWORD`.
5. Abrir `http://localhost/CityFarmac-main/` (adaptar al nombre real de la carpeta). `index.php` redirige al inicio público.
6. Para el registro y la administración de usuarios, PHP necesita permisos de escritura en `upload/datos`.

## Diagrama entidad-relación (DER)

![DER de City Farmac](docs/DER.svg)

[Versión PNG](docs/DER.png) · [Fuente Graphviz editable](docs/DER.dot)

| Relación | Cardinalidad | Clave foránea |
|---|---|---|
| Categoría – subcategoría | 0..1 padre a 0..N hijas | `categorias.categoria_padre_id` |
| Categoría – producto | 1 a 0..N | `productos.categoria_id` |
| Marca – producto | 1 a 0..N | `productos.marca_id` |
| Producto – comentario | 1 a 0..N | `comentarios.producto_id` |

PK: clave primaria; FK: clave foránea; UQ: valor único. `padre_unicidad` es una columna generada que, junto con `nombre`, impide repetir categorías bajo el mismo padre. El precio debe ser positivo y el ranking estar entre 1 y 5. Los comentarios almacenan el email, no una FK a usuarios.

## Ruta base

La ruta se adapta al nombre de la carpeta mediante los helpers de `views/layouts/rutas.php`.

## Vistas

Dirección base de los ejemplos: `http://localhost/CityFarmac/` (ajustala al nombre de tu carpeta).

### Sitio público

| Vista | URL |
|---|---|
| Home | `views/public/inicio.php` |
| Listado de productos | `views/public/catalogo.php` |
| Listado con filtros | `views/public/catalogo.php` (usar los filtros de la interfaz) |
| Listado vacío | `views/public/catalogo.php` (combinar filtros sin resultados) |
| Detalle de producto | `views/public/detalle.php?id=1` |
| Contáctenos | `views/public/contacto.php` |
| Página 404 | `error-404.php` |

### Acceso y registro

| Vista | URL |
|---|---|
| Login | `login.php` |
| Registro | `registro.php` |
| Usuario Admin | `admin@cityfarmac.com` |
| Password Admin | `Admin12345!` |

### Panel de administración

| Vista | URL |
|---|---|
| Inicio del panel | `views/admin/panel-inicio.php` |
| Productos (listado) | `views/admin/panel-productos.php` |
| Productos (alta) | `views/admin/alta-productos.php` |
| Productos (edición) | `views/admin/editar-productos.php` |
| Categorías (listado) | `views/admin/panel-categorias.php` |
| Categorías (edición) | `views/admin/editar-categorias.php` |
| Marcas (listado) | `views/admin/panel-marcas.php` |
| Marcas (edición) | `views/admin/editar-marcas.php` |
| Comentarios | `views/admin/panel-comentarios.php` |
| Usuarios (listado) | `views/admin/panel-usuarios.php` |
| Usuarios (alta) | `views/admin/alta-usuarios.php` |
| Usuarios (edición) | `views/admin/editar-usuarios.php` |
| Perfiles (listado) | `views/admin/panel-perfiles.php` |
| Perfiles (edición) | `views/admin/editar-perfiles.php` |

## Estructura de carpetas

```text
CityFarmac-main/
├── assets/          # CSS, JavaScript e imágenes
├── config/          # Conexión PDO
├── controladores/   # Operaciones del catálogo
├── data/            # Sesión, acceso y almacenamiento JSON
├── docs/            # DER
├── modelos/         # Consultas SQL del catálogo
├── sql/             # CityFarmac_tp2.sql
├── upload/          # Datos persistentes y archivos
├── views/
│   ├── admin/
│   ├── layouts/
│   ├── partials/
│   └── public/
├── index.php
├── login.php
├── registro.php
└── README.md
```

## Pruebas sugeridas

- Verificar catálogo, filtros, detalle y comentarios.
- Iniciar sesión con la cuenta de prueba y verificar altas, modificaciones y cambios de estado de productos, marcas y categorías.
- Aprobar/desaprobar comentarios y comprobar los cambios en MySQL.
- Registrar un usuario y verificar su persistencia JSON.

Las credenciales indicadas son exclusivamente para desarrollo local; no utilizar en producción.
