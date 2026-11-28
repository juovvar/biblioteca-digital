# Biblioteca Digital

Aplicación web para explorar un catálogo de libros por categorías, leerlos o descargarlos en PDF y publicar reseñas con calificación por estrellas. Está hecha sin frameworks: PHP nativo, MySQL/MariaDB, JavaScript vanilla, HTML y CSS.

[![Sitio en vivo](https://img.shields.io/badge/Sitio_en_vivo-Abrir_la_Biblioteca-2ea44f?style=for-the-badge&logo=googlechrome&logoColor=white)](https://biblioteca-digital.infinityfreeapp.com/)

<p align="center">
  <img src="docs/capturas/index_claro.png" alt="Página de inicio con las categorías del catálogo" width="100%">
</p>

---

## Funcionalidades

### Catálogo
- Página de inicio con tarjetas de categoría (Terror, Acción, Aventura y Ficción) y un carrusel de portadas por categoría.
- Modo claro y oscuro: sigue la preferencia del sistema y recuerda la elección del usuario en el navegador.
- Visitantes sin sesión: pueden ver el catálogo, y al abrir un libro se les envía al inicio de sesión.

### Ficha del libro
- Portada, título, autor(es) y sinopsis.
- **Leer en línea** y **Descargar**: los PDF solo se entregan a usuarios autenticados y solo si el archivo está registrado en la base de datos (`ver_pdf.php`). La carpeta `assets/pdfs/` no es accesible directamente.

### Reseñas
- Calificación de 1 a 5 estrellas y un comentario de hasta 1000 caracteres.
- Una reseña por usuario y libro (también lo garantiza un índice `UNIQUE` en la base de datos).
- La reseña propia se puede editar desde la ficha del libro o desde la cuenta, y se puede eliminar desde la cuenta.
- Sección de "Reseñas de la comunidad" en cada ficha (las de cuentas eliminadas no se muestran).

### Registro e inicio de sesión
- Registro con nombre, correo y contraseña. La contraseña debe tener entre 12 y 64 caracteres e incluir mayúscula, minúscula, número y carácter especial. Se valida en tiempo real en el navegador y otra vez en el servidor.
- Si ya hay una sesión iniciada, las páginas de acceso y registro ofrecen cerrarla en lugar de mostrar el formulario.

### Cuenta
- Perfil con avatar, nombre y correo.
- Cambio de avatar (JPEG, PNG o WebP; máximo 2 MB y 2000 × 2000 px). La imagen se reescala y se guarda como WebP.
- Cambio de nombre, correo y contraseña. Cambiar el correo o la contraseña exige la contraseña actual y cierra las sesiones abiertas.
- Eliminación de la cuenta (borrado lógico), con confirmación de contraseña.
- Listado "Mis reseñas" con opciones para editar y eliminar.

### Páginas legales
- Términos de uso, privacidad y soporte, organizados en pestañas.

---

## Seguridad implementada

- **Consultas preparadas** (`mysqli`) en todos los accesos a la base de datos.
- **Escapado de la salida** con `htmlspecialchars` contra XSS.
- **Tokens CSRF** en todos los formularios, incluido el cierre de sesión (que solo funciona por POST).
- **Sesiones**: cookies `HttpOnly`, `SameSite=Lax` y `Secure` en producción, `use_strict_mode`, regeneración del ID al iniciar sesión, cierre por 30 minutos de inactividad e invalidación de las demás sesiones al cambiar credenciales o eliminar la cuenta (`version_sesion`).
- **Límite de intentos** por IP y por correo/usuario en el inicio de sesión, el registro y la reautenticación (tabla `intentos_acceso`).
- **Contra la enumeración de usuarios**: mensajes genéricos y `password_verify` contra un hash ficticio cuando el correo no existe, para que el tiempo de respuesta sea el mismo.
- **Contraseñas** con `password_hash` (`PASSWORD_DEFAULT`) y rehash automático al iniciar sesión.
- **Subida de avatares**: validación de tamaño, tipo y dimensiones; la imagen se vuelve a codificar (sin metadatos) y se guarda con un nombre aleatorio.
- **Cabeceras** (`.htaccess`): Content Security Policy (`script-src 'self'`, sin JavaScript en línea), HSTS, `X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy` y `Permissions-Policy`.
- **Control de acceso** a `config/`, `views/` y `assets/pdfs/` (`Require all denied`). También se bloquea servir archivos `.sql`, `.log`, `.bak`, `.env`, `.zip`, etc.
- **Errores**: se registran en el log del servidor y nunca se muestran al usuario.

---

## Tecnologías

- **Backend:** PHP nativo (sin frameworks ni Composer).
- **Base de datos:** MariaDB / MySQL (InnoDB, `utf8mb4`).
- **Frontend:** HTML5, CSS3 y JavaScript vanilla, sin dependencias externas.
- **Servidor web:** Apache (`.htaccess` con `mod_rewrite` y `mod_headers`).
- **Despliegue:** InfinityFree con HTTPS.

---

## Requisitos

- **PHP 7.3 o superior** (recomendado 8.x). La 7.3 es la mínima porque `session_set_cookie_params()` y `setcookie()` se usan con un array de opciones.
  - Extensiones: `mysqli` (con `mysqlnd`, necesaria para `get_result()`), `gd` con soporte WebP y `mbstring`.
- **MariaDB 10.4+ o MySQL 8.0.16+**: la tabla `resenas` usa una restricción `CHECK`.
- **Apache** con `mod_rewrite` y `mod_headers`.

XAMPP incluye todo lo anterior.

---

## Instalación local (XAMPP)

1. **Clona el repositorio**
   ```bash
   git clone https://github.com/juovvar/biblioteca-digital.git
   ```

2. **Copia la aplicación a XAMPP.** Copia el **contenido** de la carpeta `htdocs/` del repositorio en `C:\xampp\htdocs\biblioteca\`.
   La carpeta tiene que llamarse `biblioteca`, porque la URL local está definida en `config/parameters.php` como `http://localhost/biblioteca/`.

3. **Crea la base de datos.** Inicia Apache y MySQL desde el panel de XAMPP, abre phpMyAdmin (`http://localhost/phpmyadmin`) y ejecuta:
   ```sql
   CREATE DATABASE db_biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. **Importa el esquema.** Con `db_biblioteca` seleccionada, ve a **Importar** y carga `database/db_biblioteca.sql`. También puedes hacerlo por consola:
   ```bash
   mysql -u root -p db_biblioteca < database/db_biblioteca.sql
   ```

5. **Configura la conexión.** En `C:\xampp\htdocs\biblioteca\config\`, copia `conexion.php.example` como `conexion.php`:
   ```bash
   cp conexion.php.example conexion.php
   ```
   Los valores locales ya vienen para la instalación por defecto de XAMPP (`localhost`, usuario `root` sin contraseña, base `db_biblioteca`). Si tu MySQL usa otras credenciales, cámbialas en la línea del entorno local. Los valores `TU_...` son para producción.

6. **Abre la aplicación** en `http://localhost/biblioteca/`.

> **No se incluyen usuarios.** Para probar la aplicación, crea una cuenta desde la página de registro.

### Notas para el entorno local

- **Usa `localhost` o `127.0.0.1`.** El proyecto sabe si está en local por la IP del servidor (`SERVER_ADDR`). Si entras por la IP de tu red local (por ejemplo `192.168.x.x`), la aplicación se comporta como en producción: la cookie de sesión se marca como `Secure` y, sobre HTTP, la sesión no se mantiene.
- **HTTPS:** la redirección a HTTPS del `.htaccess` solo se aplica al dominio de producción (`biblioteca-digital.infinityfreeapp.com`). En localhost se trabaja con HTTP.
- **Página 403 personalizada:** `ErrorDocument 403 /403.html` y las rutas `/assets/...` de `403.html` y `mantenimiento.html` son absolutas, desde la raíz del servidor. En la subcarpeta `/biblioteca/`, Apache no encuentra la página personalizada (muestra su 403 por defecto) y el fondo de esas páginas no carga. En producción, donde la app está en la raíz, funcionan bien.
- **Límites de intentos:** también están activos en local. Si te bloqueas al hacer pruebas, espera a que pase la ventana de tiempo (15 minutos para el inicio de sesión, 1 hora para el registro) o vacía la tabla `intentos_acceso`.

---

## Estructura

```
├── database/
│   └── db_biblioteca.sql       Esquema y datos de ejemplo (autores, categorías, libros, roles)
├── docs/capturas/              Capturas de pantalla
└── htdocs/                     Raíz web
    ├── index.php               Inicio y catálogo
    ├── libros.php              Ficha del libro y reseñas
    ├── cuenta.php              Panel de cuenta
    ├── login.php, registro.php, logout.php, legales.php
    ├── ver_pdf.php             Entrega protegida de los PDF
    ├── backend/                Procesamiento de formularios (login, registro, cuenta, reseñas)
    ├── config/                 Conexión, parámetros de entorno y funciones de seguridad
    ├── views/                  Cabeceras, pie de página y aviso de sesión activa
    └── assets/                 CSS, JS, imágenes, portadas y PDF de ejemplo
```

---

## Notas del modelo de datos

- **Tablas:** `libros`, `categorias`, `autores`, `libros_autor` (relación N:M), `resenas`, `usuarios`, `roles` e `intentos_acceso`.
- **Roles:** la tabla `roles` (Administrador, Usuario) está preparada para una futura gestión de permisos, pero por ahora no tiene efecto. Todos los usuarios registrados reciben el rol `Usuario`.
- **Integridad referencial:** se maneja desde la aplicación. La base de datos no tiene llaves foráneas.
- **Datos de ejemplo:** los PDF de `assets/pdfs/` son solo carátulas de prueba, no los libros completos.

---

## Capturas de pantalla

**Modo oscuro**

<p align="center">
  <img src="docs/capturas/index_oscuro.png" alt="Inicio en modo oscuro" width="100%">
</p>

**Ficha del libro**

<p align="center">
  <img src="docs/capturas/libros_oscuro1.png" alt="Ficha de un libro" width="100%">
</p>

**Reseñas de la comunidad**

<p align="center">
  <img src="docs/capturas/libros_oscuro2.png" alt="Reseñas de la comunidad" width="100%">
</p>

**Panel de cuenta**

<p align="center">
  <img src="docs/capturas/cuenta_1.png" alt="Panel de cuenta" width="100%">
</p>

Más capturas (registro, ventanas de ajustes de la cuenta, edición de reseñas, vista en tablet y recorridos animados) en [`docs/capturas/`](docs/capturas/).

---

## Licencia

Distribuido bajo la licencia MIT. Consulta [LICENSE](LICENSE).

---

## Autor

**Juan José Oviedo Varona** - GitHub [@juovvar](https://github.com/juovvar)
