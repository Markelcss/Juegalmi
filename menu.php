<?php
    $url = $_SERVER['REQUEST_URI'];
?>
<nav>
    <ul class="menunivel1">
        <li class="<?php if(str_contains($url, 'index.php') || $url == '/' || substr($url, -1) == '/') echo 'activo'; ?>">
            <a href="index.php">Portada</a>
        </li>
        <li class="<?php if(str_contains($url, 'generos.php')) echo 'activo'; ?>">
            <a href="#">Generos</a>
            <ul class="menunivel2">
                <?php
                    include_once 'bbdd.php';
                    $todasCategorias = get_categorias();
                    $cantidadCategorias = sizeof($todasCategorias);
                    for($i = 0; $i < $cantidadCategorias; $i++) {
                        $idCat = urlencode($todasCategorias[$i]['idCategoria']);
                        $nombreCat = htmlspecialchars($todasCategorias[$i]['nombre'], ENT_QUOTES, 'UTF-8');
                        echo "<li><a href='generos.php?id=".$idCat."'>".$nombreCat."</a></li>";
                    }
                ?>
            </ul>
        </li>
        <li class="<?php if(str_contains($url, 'recomendaciones.php')) echo 'activo'; ?>">
            <a href="recomendaciones.php">Recomendaciones</a>
            <ul class="menunivel2">
                <li><a href="buscador.php">Buscar</a></li>
            </ul>
        </li>
        <li class="<?php if(str_contains($url, 'login.php') || str_contains($url, 'registro.php') || str_contains($url, 'GestionJuegos.php')) echo 'activo'; ?>">  
            <?php
            if (isset($_SESSION['usuario'])) {
                $nombreUsuario = htmlspecialchars($_SESSION['usuario']['nombre'], ENT_QUOTES, 'UTF-8');
                echo "<a href='#'><img src='images/masculino.png' class='icono-menu'/>" . $nombreUsuario . "</a>";
                echo "<ul class='menunivel3'>";
                echo "<li><a href='GestionJuegos.php'>Gestión de Juegos</a></li>";
                echo "<li><a href='logout.php'>Cerrar sesión</a></li>";
                echo "</ul>";
            } else {
                echo '<a href="login.php"><img src="images/masculino.png" class="icono-menu"/>Login</a>';
                echo '<ul class="menunivel3">';
                echo '<li><a href="registro.php">Registro</a></li>';
                echo '</ul>';
            }
            ?>
        </li>
    </ul>
</nav>
