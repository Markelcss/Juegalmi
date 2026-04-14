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
        <h2>Recomendaciones</h2>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Compañia</th>
                    <th>Argumento</th>
                    <th>GamePlay</th>
                    <th>Precio</th>
                    <th>Comprar</th>
                </tr>
                <tr>
                    <th>Introducir Busqueda</th>
                    <th colspan="4"><input type="text" id="Filtro" name="Filtro"></th>
                    <th> <button id = "limpiarFiltro" value="limpiar">Limpiar</button></th>
                </tr>
            <tr>
                <th><label for="opciones">Elige una opción:</label></th>
                <th colspan="2"><select id="opciones" name="opciones">
                        <option value="nombre">Nombre</option>
                        <option value="argumento">Argumento</option>
                        <option value="precio">Precio</option>
                    </select>
                </th>
               
            </tr>
             
            </thead>
            <tbody>
                <tr>
                    <td>Witcher3</td>
                    <td>CD Project</td>
                    <td>El jugador controla a Geralt de Rivia</td>
                    <td>
                        <video controls>
                            <source src="videos/ssvid.app--KILLING-BANDITS-The-Witcher-3-Combat-Gameplay_1080p.mp4" type="video/mp4"/>
                            <source src="videos/witcher3.ogg" type="video/ogg"/>
                        </video>
                    </td>
                    <td>23,60€</td>
                    <td> <img src="images/carrito.png" class="iconocompra">
                    </td>
                </tr>
                <tr>
                    <td>Cyberpunk</td>
                    <td>CD Project</td>
                    <td>El jugador controla un punki</td>
                    <td>
                        <iframe src="https://www.youtube.com/embed/AT5PlpAKo0I?si=dpsVBSUpBJlREPzp" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </td>
                    <td>35,60€</td>
                    <td> <img src="images/carrito.png" class="iconocompra"></td>
                </tr>

            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4">Total de juegos en la tabla: 2</td>
                    <td>Total precio:94€</td>
                    <td></td>
                </tr>
                <tr>
                    <td colspan="6"><p><strong>Nota</strong>los precios son aproximados</p></td>        
                </tr>

            </tfoot>
        </table>
    </main>
    


    <footer>
        <a href="#"> Sobre nosotros</a>
        <a href="#"> Condiciones legales</a>
        <a href="#"> Contacto</a>
    </footer>


       <script src="javascript/jquery-4.0.0.min.js"></script>
    <script src="javascript/recomendaciones.js"></script>
</body>
</html>