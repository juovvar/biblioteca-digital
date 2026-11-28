-- =====================================================================
-- Biblioteca Digital - Esquema y datos de ejemplo
-- Motor: MariaDB 10.4+ / MySQL 8.0.16+
--
-- Uso:
--   1. Crea una base de datos vacía, por ejemplo: CREATE DATABASE db_biblioteca CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
--   2. Importa este archivo en ella (phpMyAdmin > Importar, o
--      mysql -u root -p db_biblioteca < database/db_biblioteca.sql)
--
-- Incluye datos de ejemplo para autores, categorías, libros y roles.
-- Las tablas usuarios, resenas e intentos_acceso se crean vacías:
-- crea tu cuenta desde la página de registro.
-- =====================================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

DROP TABLE IF EXISTS `resenas`;
DROP TABLE IF EXISTS `libros_autor`;
DROP TABLE IF EXISTS `libros`;
DROP TABLE IF EXISTS `autores`;
DROP TABLE IF EXISTS `categorias`;
DROP TABLE IF EXISTS `usuarios`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `intentos_acceso`;

-- ---------------------------------------------------------------------
-- Tabla: autores
-- ---------------------------------------------------------------------

CREATE TABLE `autores` (
  `id_autor` int(11) NOT NULL,
  `nombre_autor` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `autores` (`id_autor`, `nombre_autor`) VALUES
(1, 'Bram Stoker'),
(2, 'Stephen King'),
(3, 'Mary Shelley'),
(4, 'Robert Ludlum'),
(5, 'Michael Crichton'),
(6, 'Tom Clancy'),
(7, 'Ursula K. Le Guin'),
(8, 'Jon Krakauer'),
(9, 'Robert Louis Stevenson'),
(10, 'James Clavell'),
(11, 'Gabriel García Márquez'),
(12, 'Madeline Miller'),
(13, 'Taylor Jenkins Reid'),
(14, 'Carlos Ruiz Zafón');

-- ---------------------------------------------------------------------
-- Tabla: categorias
-- ---------------------------------------------------------------------

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(50) NOT NULL,
  `descripcion` mediumtext DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`id_categoria`, `nombre_categoria`, `descripcion`) VALUES
(1, 'Terror', 'Relatos llenos de misterio, suspenso y situaciones escalofriantes.'),
(2, 'Accion', 'Historias dinámicas con ritmo acelerado y grandes desafíos.'),
(3, 'Aventura', 'Viajes, descubrimientos y desafíos en lugares lejanos.'),
(4, 'Ficcion', 'Mundos imaginarios, elementos fantásticos o ciencia ficción.');

-- ---------------------------------------------------------------------
-- Tabla: intentos_acceso (registro de intentos para limitar accesos)
-- ---------------------------------------------------------------------

CREATE TABLE `intentos_acceso` (
  `id` int(11) NOT NULL,
  `accion` varchar(20) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `identificador` varchar(100) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabla: libros
-- ---------------------------------------------------------------------

CREATE TABLE `libros` (
  `id_libro` int(11) NOT NULL,
  `id_categoria` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `sinopsis` mediumtext DEFAULT NULL,
  `portada_url` varchar(255) DEFAULT NULL,
  `archivo_pdf` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `libros` (`id_libro`, `id_categoria`, `titulo`, `sinopsis`, `portada_url`, `archivo_pdf`) VALUES
(1, 1, 'Drácula', 'El joven abogado Jonathan Harker viaja a Transilvania para ayudar al conde Drácula a comprar una propiedad en Londres, sin imaginar que se encontrará con una criatura legendaria.', 'dracula.webp', 'dracula.pdf'),
(2, 1, 'El Resplandor', 'Narra cómo Jack Torrance, un alcohólico en recuperación, acepta ser el cuidador invernal del aislado Hotel Overlook con su familia. El hotel, poseedor de una entidad maligna, corrompe a Jack, quien se vuelve violento, mientras su hijo Danny utiliza sus habilidades psíquicas para sobrevivir al acoso sobrenatural.', 'elresplandor3.webp', 'elresplandor.pdf'),
(3, 1, 'Frankenstein', 'Narra la historia del científico Víctor Frankenstein, quien, obsesionado con vencer la muerte, crea vida a partir de cadáveres.', 'frankenstein.webp', 'frankenstein.pdf'),
(4, 1, 'It', 'Narra la lucha del \"Club de los Perdedores\", siete niños marginados en Derry, Maine, contra una entidad polimórfica que despierta cada 27 años para alimentarse del miedo, a menudo personificada como el payaso Pennywise.', 'it.webp', 'it.pdf'),
(5, 2, 'Area 81', 'Un niño y su hermano son perseguidos por una fuerza misteriosa y buscan la ayuda de un grupo de desconocidos en una vieja área de descanso abandonada.', 'area81.webp', 'area81.pdf'),
(6, 2, 'El caso BOURNE', 'Narra la historia de Jason Bourne , un hombre con extraordinarias habilidades de supervivencia que sufre amnesia retrógrada y debe descubrir su verdadera identidad', 'big.webp', 'big.pdf'),
(7, 2, 'CONGO', 'En lo profundo de la selva tropical africana, cerca de las legendarias ruinas de la Ciudad Perdida de Zinj, una expedición de ocho geólogos estadounidenses es asesinada misteriosa y brutalmente en cuestión de minutos.', 'congo.webp', 'congo.pdf'),
(8, 2, 'Sin remordimientos', 'Sin remordimientos ofrece una historia que es dinamita pura. John Kelly vive una frenética odisea personal ambientada en el ojo del huracán del mundo actual: por un lado, inicia una implacable cruzada contra los narcotraficantes que han arruinado la vida de la mujer a la que ama.', 'sinremordimientos.webp', 'sinremordimientos.pdf'),
(9, 3, 'El nombre del mundo es bosque', 'La trama cuenta la historia de una colonia militar que recolecta madera en el planeta ficticio de Athshe, instalada por personas de la Tierra (llamada «Terra»). Los colonos esclavizan a los nativos, completamente carentes de agresividad, y los tratan con dureza.', 'elnombredelmundo.webp', 'elnombredelmundo.pdf'),
(10, 3, 'Hacia rutas salvajes', 'Reconstruye la historia real de Christopher McCandless, un joven recién graduado que en 1990 dona sus ahorros, abandona su vida acomodada y recorre Estados Unidos con lo mínimo hasta adentrarse solo en los bosques de Alaska, donde fue hallado sin vida dentro de un autobús abandonado.', 'haciarutassalvajes.webp', 'haciarutassalvajes.pdf'),
(11, 3, 'La isla del tesoro', 'La llegada de un misterioso marino a la posada de su padre cambiará la vida del joven Jim Hawkins. El viejo confraternizará con él y, al morir repentinamente en la posada, Jim hallará entre sus cosas un mapa que revela la situación de un tesoro pirata enterrado en una isla remota.', 'isladeltesoro.webp', 'isladeltesoro.pdf'),
(12, 3, 'SHOGUN', 'Shogun es una obra de ficción histórica basada en la lucha de poder entre los sucesores de Toyotomi Hideyoshi que condujo a la fundación del shogunato Tokugawa . Clavell basó cada personaje en una figura histórica, pero cambió sus nombres para añadir negación narrativa a la historia.', 'shogun.webp', 'shogun.pdf'),
(13, 4, 'Cien años de soledad', 'Entre la boda de José Arcadio Buendía con Úrsula Iguarán hasta la maldición de Aureliano Babilonia transcurre todo un siglo. Cien años de soledad para una estirpe única, fantástica, capaz de fundar una ciudad tan especial como Macondo y de engendrar niños con cola de cerdo.', 'cienanosdesoledad.webp', 'cienanosdesoledad.pdf'),
(14, 4, 'CIRCE', 'Temeroso, Zeus la destierra a una isla desierta, donde Circe perfecciona sus oscuras artes, doma bestias salvajes y se va topando con númerosas figuras célebres de la mitología griega: desde el Minotauro hasta Dédalo y su desventurado hijo Ícaro, la asesina Medea y, por supuesto, el astuto Odiseo.', 'circe.webp', 'circe.pdf'),
(15, 4, 'Los siete maridos', 'Evelyn Hugo, el icono de Hollywood que se ha recluido a su edad madura, por fin decide contar la verdad sobre su vida llena de glamour y de escándalos. Pero cuando para ello elige a Monique Grant, una periodista desconocida, nadie se sorprende más que la propia Monique. ¿Por que ella? ¿Por que ahora?', 'sietemaridos.webp', 'sietemaridos.pdf'),
(16, 4, 'La sombra del viento', 'La trama se desenvuelve en una embrujada Barcelona donde, junto a su nuevo amigo Fermín, intentará descubrir la verdad que envuelve a un enigmático ser que a toda costa intenta enterrar el pasado de Julián Carax. Una novela de suspense que intenta mezclar lo real con la fantasía, el misterio con el amor.', 'sombradeviento.webp', 'sombradeviento.pdf');

-- ---------------------------------------------------------------------
-- Tabla: libros_autor (relación libros <-> autores)
-- ---------------------------------------------------------------------

CREATE TABLE `libros_autor` (
  `id_libro` int(11) NOT NULL,
  `id_autor` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `libros_autor` (`id_libro`, `id_autor`) VALUES
(1, 1),
(2, 2),
(4, 2),
(5, 2),
(3, 3),
(6, 4),
(7, 5),
(8, 6),
(9, 7),
(10, 8),
(11, 9),
(12, 10),
(13, 11),
(14, 12),
(15, 13),
(16, 14);

-- ---------------------------------------------------------------------
-- Tabla: resenas
-- ---------------------------------------------------------------------

CREATE TABLE `resenas` (
  `id_resena` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `id_libro` int(11) NOT NULL,
  `calificacion` tinyint(3) UNSIGNED NOT NULL,
  `comentario` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp(),
  CONSTRAINT `chk_resenas_calificacion` CHECK (`calificacion` BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Tabla: roles (preparada para una futura gestión de permisos; aún no se usa)
-- ---------------------------------------------------------------------

CREATE TABLE `roles` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `roles` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Usuario');

-- ---------------------------------------------------------------------
-- Tabla: usuarios
-- ---------------------------------------------------------------------

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `id_rol` int(11) NOT NULL DEFAULT 2,
  `nombre` varchar(100) NOT NULL,
  `correo` varchar(100) NOT NULL,
  `contrasena` varchar(120) NOT NULL,
  `avatar_url` varchar(255) DEFAULT 'assets/images/usuario.webp',
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp(),
  `eliminado` tinyint(1) NOT NULL DEFAULT 0,
  `version_sesion` int(10) UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ---------------------------------------------------------------------
-- Índices
-- ---------------------------------------------------------------------

ALTER TABLE `autores`
  ADD PRIMARY KEY (`id_autor`);

ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

ALTER TABLE `intentos_acceso`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_accion_ip_fecha` (`accion`,`ip`,`fecha`),
  ADD KEY `idx_accion_ident_fecha` (`accion`,`identificador`,`fecha`);

ALTER TABLE `libros`
  ADD PRIMARY KEY (`id_libro`),
  ADD KEY `id_categoria` (`id_categoria`);

ALTER TABLE `libros_autor`
  ADD PRIMARY KEY (`id_libro`,`id_autor`),
  ADD KEY `id_autor` (`id_autor`);

ALTER TABLE `resenas`
  ADD PRIMARY KEY (`id_resena`),
  ADD UNIQUE KEY `uq_resena_usuario_libro` (`id_usuario`,`id_libro`),
  ADD KEY `idx_id_libro` (`id_libro`);

ALTER TABLE `roles`
  ADD PRIMARY KEY (`id_rol`);

ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `correo` (`correo`),
  ADD KEY `id_rol` (`id_rol`);

-- ---------------------------------------------------------------------
-- AUTO_INCREMENT
-- ---------------------------------------------------------------------

ALTER TABLE `autores`
  MODIFY `id_autor` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `intentos_acceso`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `libros`
  MODIFY `id_libro` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `resenas`
  MODIFY `id_resena` int(11) NOT NULL AUTO_INCREMENT;

ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT;

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
