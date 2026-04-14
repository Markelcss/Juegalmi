<?php
    session_start();
    if(!isset($_SESSION['usuario'])) {
        header("Location: login.php");
        exit;
    }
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
    <link rel="stylesheet" href="css/recomendaciones.css"/>
    <link rel="stylesheet" href="css/gestionJuegos.css"/>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tagesschrift&display=swap" rel="stylesheet">
</head>
<body>
<header>
    <div id="primerafilaencabezado">
        <a href="index.php"><img src="images/mando.png" id="logo" alt="Logo de un mando"/></a>
        <h1>JuegoAlmi</h1>
        <a href="index.php"><img src="images/ratón.png" id="logo2" alt="Logo de un ratón"/></a>
    </div>

    <p>Tu tienda de cercanía</p>

    <?php 
        include 'menu.php';
    ?>
</header>

    <main>
        <h2>Gestion Juegos</h2>
        
        <a href="añadirJuego.php" class="añadirJuego">Añadir JUEGO</a>
        

        <table>
            <thead>
                <tr>
                    <th>Imagen</th>
                    <th>Nombre</th>
                    <th>Argumento</th>
                    <th>Categoría</th>
                    <th>Editar</th>
                    <th>Eliminar</th>
                </tr>
            </thead>

            <tbody>
                <?php
                    include_once 'bbdd.php';
                    $juegos = insertarjuegos();
                    $cantidadJuegos = sizeof($juegos);
                    for ($i = 0; $i < $cantidadJuegos; $i++)
                    {
                        echo "<tr>";
                            $imagen = !empty($juegos[$i]['imagen']) ? htmlspecialchars($juegos[$i]['imagen']) : 'images/placeholder.png';
                            echo "<td><img src='" . $imagen . "' alt='Imagen juego' style='width: 50px; height: 50px; object-fit: cover;'></td>";
                            echo "<td>" . htmlspecialchars($juegos[$i]['titulo']) . "</td>";
                            echo "<td>" . htmlspecialchars($juegos[$i]['descripcion']) . "</td>";
                            echo "<td>" . htmlspecialchars($juegos[$i]['nombre']) . "</td>";
                            $idJuego = $juegos[$i]['id_juego'];
                            echo "<td><a href='editarJuego.php?id=" . $idJuego . "'><img src='images/editar.png' alt='Editar' class='iconoEditar'></a></td>";
                            echo "<td><a href='eliminarJuego.php?id=" . $idJuego . "'><img src='images/eliminar.png' alt='Eliminar' class='iconoEliminar'></a></td>";
                        echo "</tr>";
                    }
                ?>
            </tbody>
        </table>
        
    </main>

    <footer>
        <a href="#"> Sobre nosotros</a>
        <a href="#"> Condiciones legales</a>
        <a href="#"> Contacto</a>
    </footer>
</body>
</html>