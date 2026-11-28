<?php
require_once 'config/parameters.php';
require_once 'config/conexion.php';
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
// Funcion para obtener los libros por categoria
function obtenerLibrosPorCategoria($conexion, $categoriaNombre) {
    $sql = "SELECT l.* FROM libros l 
            JOIN categorias c ON l.id_categoria = c.id_categoria 
            WHERE c.nombre_categoria = ?";
    $stmt = $conexion->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("s", $categoriaNombre);
        $stmt->execute();
        return $stmt->get_result();
    }
    return false;
}
// Funcion para obtener todas las categorias
function obtenerCategorias($conexion) {
    $sql = "SELECT * FROM categorias";
    return $conexion->query($sql);
}
if (isset($_SESSION['id_usuario'])) {
    require_once 'views/header.php';
} else {
    require_once 'views/header_publico.php';
}
?>
<main class="Contenedor principal">
    <div style="width: 100%; padding: 20px 15px; box-sizing: border-box; text-align: center; overflow: hidden;">
        <h1 class="titulo-seccion" style="font-size: clamp(1.2rem, 4vw, 2.3rem); white-space: nowrap; margin: 0 auto; text-align: center;">
        	Bienvenido a la biblioteca digital
        </h1>
    </div>
    <div class="Conthtl" style="padding: 20px 80px; gap: 20px; display: flex; align-items: center; box-sizing: border-box; width: 100% !important; max-width: 100% !important; margin: 0 !important;">
        <div style="flex: 1; width: 100%;">
            <h2 class="titulo-seccion" style="text-align: left;">¿Quiénes somos?</h2>
            <p style="font-size: 1.1rem; line-height: 1.6; font-weight: 500;">
                Explora un universo de historias y aprendizaje a un solo clic. Nuestra plataforma conecta a lectores y 
                estudiantes con miles de títulos digitales, permitiendo una gestión de préstamos ágil y una búsqueda inteligente.
            </p>
        </div>
        <div style="flex: 1; width: 100%; text-align: center;">
            <img src="assets/images/biblioteca.webp" alt="Edificio" style="width: 100%; max-width: 500px; height: auto; border-radius: 20px; border: none; box-shadow: none;">
        </div>
    </div>
    <div id="catalogo" style="width: 100%; text-align: center; margin-top: 40px; box-sizing: border-box;">
    <h2 class="titulo-seccion">¿Qué quieres leer?</h2>
    <div class="Conthcj" style="display: flex; justify-content: center; align-items: stretch; flex-wrap: wrap; gap: 20px; width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 15px; box-sizing: border-box;">
    <?php 
    $categorias = obtenerCategorias($conexion);
    $emojis = [
        'Terror' => '👻',
        'Acción' => '💥',
        'Accion' => '💥',
        'Aventura' => '🗺️',
        'Ficción' => '🚀',
        'Ficcion' => '🚀'
    ];
    if ($categorias && $categorias->num_rows > 0):
        while($cat = $categorias->fetch_assoc()):
            $emoji = isset($emojis[$cat['nombre_categoria']]) ? $emojis[$cat['nombre_categoria']] : '📚';
            // Crea un id de ancla limpio
            $ancla = 'cat-' . strtolower(preg_replace('/[^a-zA-Z0-9]/', '', $cat['nombre_categoria']));
    ?>
            <div class="Contvcc Brd20 Smbr1 tarjeta-categoria" style="flex: 1 1 200px; background-color: #ffffff56; padding: 25px 20px; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between;">
                <div>
                    <span style="font-size: 3rem; display: block; margin-bottom: 10px;"><?=$emoji?></span>
                    <h3 style="font-size: 1.4rem; margin: 10px 0;"><?=htmlspecialchars($cat['nombre_categoria'])?></h3>
                    <p style="font-size: 0.95rem; line-height: 1.4; color: #444;"><?=htmlspecialchars($cat['descripcion'])?></p>
                </div>
                <div style="margin-top: 15px;">
                    <a href="#<?=$ancla?>"><button class="Bt1">Explorar</button></a>
                </div>
            </div>
    <?php 
        endwhile;
    endif; 
    ?>
        </div>
    </div>
    <!-- Carruseles de Libros por Categoria -->
    <div style="padding: 40px 80px;">
        <!-- Terror -->
        <h3 id="cat-terror">Terror</h3>
        	<div class="Conthcl Smbr2" style="background: #fff; padding: 10px; margin-bottom: 40px; position: relative; display: flex; align-items: center; justify-content: flex-start !important; overflow: hidden; flex-direction: row !important; border: 1px solid #e0e0e0; width: 100% !important;">
        		<button class="Bt2 btn-scroll-prev" data-target="terror-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; left: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❮</button>
					<div id="terror-scroll" style="display: flex; justify-content: flex-start !important; margin-right: auto !important; overflow-x: hidden; scroll-behavior: smooth; gap: 20px; padding: 10px 60px; width: 100%; box-sizing: border-box;">
                        <?php 
                        $librosTerror = obtenerLibrosPorCategoria($conexion, 'Terror');
                        if ($librosTerror && $librosTerror->num_rows > 0):
                            while($libro = $librosTerror->fetch_assoc()): 
                        ?>
                            <?php 
                                $urlDetalle = isset($_SESSION['id_usuario']) ? 'libros.php?id=' . (int)$libro['id_libro'] : 'login.php';
                            ?>
                            <div class="product" style="width: 200px; height: 300px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <a href="<?=$urlDetalle?>" style="display: block; width: 100%; height: 100%;">
                                    <img src="assets/images/caratula/terror/<?=htmlspecialchars($libro['portada_url'], ENT_QUOTES, 'UTF-8')?>" 
                                         alt="<?=htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8')?>" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </a>
                            </div>
                        <?php 
                            endwhile; 
                        else:
                            echo "<p style='padding: 20px;'>Próximamente más títulos de Terror...</p>";
                        endif; 
                        ?>
            		</div>
            <button class="Bt2 btn-scroll-next" data-target="terror-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; right: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❯</button> 
        </div>
        <!-- Acción -->
        <h3 id="cat-accion">Acción</h3>
            <div class="Conthcl Smbr2" style="background: #fff; padding: 10px; margin-bottom: 40px; position: relative; display: flex; align-items: center; overflow: hidden; flex-direction: row !important;">
               <button class="Bt2 btn-scroll-prev" data-target="accion-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; left: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❮</button>
            		<div id="accion-scroll" style="display: flex; overflow-x: hidden; scroll-behavior: smooth; gap: 20px; padding: 10px 60px; width: 100%;">
                        <?php 
                        $librosAccion = obtenerLibrosPorCategoria($conexion, 'Accion');
                        if ($librosAccion && $librosAccion->num_rows > 0):
                            while($libro = $librosAccion->fetch_assoc()): 
                        ?>
                            <?php 
                                $urlDetalle = isset($_SESSION['id_usuario']) ? 'libros.php?id=' . (int)$libro['id_libro'] : 'login.php';
                            ?>
                            <div class="product" style="width: 200px; height: 300px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <a href="<?=$urlDetalle?>" style="display: block; width: 100%; height: 100%;">
                                    <img src="assets/images/caratula/accion/<?=htmlspecialchars($libro['portada_url'], ENT_QUOTES, 'UTF-8')?>" 
                                         alt="<?=htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8')?>" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </a>
                            </div>
                        <?php 
                            endwhile; 
                        else:
                            echo "<p style='padding: 20px;'>Próximamente más títulos de Acción...</p>";
                        endif; 
                        ?>
            		</div>
           <button class="Bt2 btn-scroll-next" data-target="accion-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; right: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❯</button> 
     	</div>
        <!-- Aventura -->
        <h3 id="cat-aventura">Aventura</h3>
        	<div class="Conthcl Smbr2" style="background: #fff; padding: 10px; margin-bottom: 40px; position: relative; display: flex; align-items: center; overflow: hidden; flex-direction: row !important;">
            	<button class="Bt2 btn-scroll-prev" data-target="aventura-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; left: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❮</button>
                    <div id="aventura-scroll" style="display: flex; overflow-x: hidden; scroll-behavior: smooth; gap: 20px; padding: 10px 60px; width: 100%;">
                        <?php 
                        $librosAventura = obtenerLibrosPorCategoria($conexion, 'Aventura');
                        if ($librosAventura && $librosAventura->num_rows > 0):
                            while($libro = $librosAventura->fetch_assoc()): 
                        ?>
                            <?php 
                                $urlDetalle = isset($_SESSION['id_usuario']) ? 'libros.php?id=' . (int)$libro['id_libro'] : 'login.php';
                            ?>
                            <div class="product" style="width: 200px; height: 300px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <a href="<?=$urlDetalle?>" style="display: block; width: 100%; height: 100%;">
                                    <img src="assets/images/caratula/aventura/<?=htmlspecialchars($libro['portada_url'], ENT_QUOTES, 'UTF-8')?>" 
                                         alt="<?=htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8')?>" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </a>
                            </div>
                        <?php 
                            endwhile; 
                        else:
                            echo "<p style='padding: 20px;'>Próximamente más títulos de Aventura...</p>";
                        endif; 
                        ?>
            		</div>
			<button class="Bt2 btn-scroll-next" data-target="aventura-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; right: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❯</button> 
      	</div>
        <!-- Ficción -->
        <h3 id="cat-ficcion">Ficción</h3>
        	<div class="Conthcl Smbr2" style="background: #fff; padding: 10px; margin-bottom: 40px; position: relative; display: flex; align-items: center; overflow: hidden; flex-direction: row !important;">
            	<button class="Bt2 btn-scroll-prev" data-target="ficcion-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; left: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❮</button>
            		<div id="ficcion-scroll" style="display: flex; overflow-x: hidden; scroll-behavior: smooth; gap: 20px; padding: 10px 60px; width: 100%;">
                        <?php 
                        $librosFiccion = obtenerLibrosPorCategoria($conexion, 'Ficcion');
                        if ($librosFiccion && $librosFiccion->num_rows > 0):
                            while($libro = $librosFiccion->fetch_assoc()): 
                        ?>
                            <?php 
                                $urlDetalle = isset($_SESSION['id_usuario']) ? 'libros.php?id=' . (int)$libro['id_libro'] : 'login.php';
                            ?>
                            <div class="product" style="width: 200px; height: 300px; flex-shrink: 0; border-radius: 15px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.1);">
                                <a href="<?=$urlDetalle?>" style="display: block; width: 100%; height: 100%;">
                                    <img src="assets/images/caratula/ficcion/<?=htmlspecialchars($libro['portada_url'], ENT_QUOTES, 'UTF-8')?>" 
                                         alt="<?=htmlspecialchars($libro['titulo'], ENT_QUOTES, 'UTF-8')?>" 
                                         style="width: 100%; height: 100%; object-fit: cover; border-radius: 15px;">
                                </a>
                            </div>   
                        <?php 
                            endwhile; 
                        else:
                            echo "<p style='padding: 20px;'>Próximamente más títulos de Ficción...</p>";
                        endif; 
                        ?>
            		</div>
            <button class="Bt2 btn-scroll-next" data-target="ficcion-scroll" style="border-radius: 50%; width: 40px; height: 40px; position: absolute; right: 10px; z-index: 10; flex-shrink: 0; background-image: none !important; box-shadow: none !important; filter: none !important; outline: none !important; border: none !important;">❯</button> 
      </div>
</div>
</main>
<script src="<?=base_url?>assets/js/carrusel.js"></script>
<?php require_once 'views/footer.php'; ?>