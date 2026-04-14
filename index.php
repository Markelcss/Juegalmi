<?php
session_start();
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JuegoAlmi</title>
    <meta name="description" content="Página de una tienda de videojuegos"/>
    <meta name="keywords" content="tienda,juegos.bilbao"/>

    <link rel="stylesheet" href="css/styleflex.css"/>
    <link rel="stylesheet" href="css/portada.css"/>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tagesschrift&display=swap" rel="stylesheet">
</head>
<body>
     <header>
        <div id="primerafilaencabezado">
            <a href="index.php"><img src="images/images.jpg" id="logo" alt="Logo de un mando"/></a>
            <h1>JuegoAlmi</h1>
            <a href="index.php"><img src="images/raton.png" id="logo2" alt="Logo de un ratón"/></a>
            
        </div>
        <p>Tu tienda de cercanía</p>

        <?php
            include 'bbdd.php';
            include 'menu.php';
        ?>
    </header>
    <main>

    <a href="index.php"><img src="images/waza.jpeg" id="logo3" alt="Logo de unas gafas" style="display: none;"/></a>
        <?php
         for($i = 0; $i < sizeof ($todasCategorias); $i++)
        {
         
            echo "<div class='titulo-categoria'>";
            echo "<h2> Juegos ".$todasCategorias[$i]['nombre']."</h2>";
            echo "<img class='iconoagrandar' src='images/menos.png' alt='Icono de agrandar' data-target='cat-".$todasCategorias[$i]['idCategoria']."'/>";
            echo "</div>";
            echo "<div class='Imagenes' id='cat-".$todasCategorias[$i]['idCategoria']."'>";

            $juegosCategoria = get_juegos_categoria($todasCategorias[$i]['idCategoria']);

            for($j = 0; $j < sizeof ($juegosCategoria); $j++)
                {
                    echo "<div class='Juego ".($todasCategorias[$i]['nombre'])."'>";
                    echo "<figure>";
                    echo "<img src='".$juegosCategoria[$j]['imagen']."' alt='Portada del ".$juegosCategoria[$j]['titulo']."' class='imagen'/>";
                    echo "<figcaption>Portada del ".$juegosCategoria[$j]['titulo']."</figcaption>";
                    echo "<h3>".$juegosCategoria[$j]['titulo']."<h3>";
                    echo "<p>".$juegosCategoria[$j]['descripcion']."</p>";
                    echo "<div>";
                    echo"<p>Venta desde: <time>14:00</time>";
                    echo"<address>Lehendakari Aguirre 21, Bilbao</address>";
                    echo"Precio: <span>".$juegosCategoria[$j]['precio']."</span>";
                    echo "<a href='".$juegosCategoria[$j]['enlace']."' target='_blank'>Mas información...</a>";
                    echo"</div>";

                    
                   
                    echo "</figure>";
                    echo "</div>";
                }
                echo "</div>";
        }
        ?>
    </main>
     <footer>
        <a href="#"> Sobre nosotros</a>
        <a href="#"> Condiciones legales</a>
        <a href="#"> Contacto</a>
    </footer>

<script src="javascript/jquery-4.0.0.min.js"></script>
<script src="javascript/index.js"></script>

</body>
</html>
