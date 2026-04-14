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
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tagesschrift&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div id="primerafilaencabezado">
            <a href="index.php"><img src="images/4082130.png" id="logo" alt="Logo de un mando"/></a>
            <h1>JuegoAlmi</h1>
            <a href="index.php"><img src="images/7304451.png" id="logo2" alt="Logo de un ratón"/></a>
        </div>
        <p>Tu tienda de cercanía</p>

        <nav>
            <ul class= "menunivel1">
                <li><a href="index.php">Portada</a></li>
                <li>
                    <a href="#">Generos</a>
                    <ul class="menunivel2"></ul>
                        
                </li>
                <li class="activo">
                    <a href="recomendaciones.php">Recomendaciones</a></li>
                </li>
                <li><a href="login.php"><img src="images/masculino.png" class="icono-menu">Login</a>
                <ul class="menunivel3">
                <li ><a href="registro.php">Registro</a></li>
                </ul>
            </ul>
        </nav>
    </header>
    <main>
        <select id="SelectorCategoria">
            <?php
            include 'bbdd.php';
            $categorias = get_categorias();
            for ($i = 0; $i < sizeof($categorias); $i++) {
                echo "<option value='" . $categorias[$i]['idCategoria'] . "'>" . $categorias[$i]['nombre'] . "</option>";
            }
            ?>
        </select>
        <select id="SelectorJuego">


        </select>

        <div id="DetallesJuego">

        </div>

        </main>




    <footer>
        <a href="#"> Sobre nosotros</a>
        <a href="#"> Condiciones legales</a>
        <a href="#"> Contacto</a>
    </footer>


       <script src="javascript/jquery-4.0.0.min.js"></script>
    <script src="javascript/buscador.js"></script>
</body>
</html>