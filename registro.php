<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JuegoAlmi</title>
    <meta name="description" content="Página de una tienda de videojuegos" />
    <meta name="keywords" content="tienda,videojuegos,bilbao" />

    <link rel="stylesheet" href="css/styleflex.css" />
    <link rel="stylesheet" href="css/registro.css" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Tagesschrift&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div id="primerafilaencabezado">
            <a href="index.php"><img src="images/mando.png" id="logo" alt="Logo de un mando"/></a>
            <h1>JuegoAlmi</h1>
            <a href="index.php"><img src="images/ratón.png" id="logo2" alt="Icono con un ratón de pc"/></a>
        </div>
        <p>Tu tienda de cercanía</p>

        <?php
            include_once 'menu.php';
        ?>
    </header>
    

    <main>
        <h2>Registro</h2>
        <form id="formulario" action="insertarUsuario.php" method="post">
            <div id="InfoWeb">
                <div class="parformulario">
                    <label for="name">Nombre:</label>
                    <input type="text" id="name" name="name" placeholder="Escriba su nombre"/>
                </div>
                <div class="parformulario">
                    <label for="user">Usuario:</label>
                    <input type="text" id="user" name="user" placeholder="Escriba su usuario"/>
                </div>
                <div class="parformulario">
                    <label for="password">Contraseña:</label>
                    <input type="password" id="password" name="password" placeholder="Escriba su contraseña"/>
                </div>
                <button class="boton" type="button" id="siguiente">Siguiente</button>
            </div>

            <div id="infopersonal" style="display: none;">
                <div class="parformulario">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" placeholder="Escriba su email"/>
                </div>
                <div class="parformulario">
                    <label for="apellido1">Apellido 1:</label>
                    <input type="text" id="apellido1" name="apellido1" placeholder="Primer apellido"/>
                </div>           
                <div class="parformulario">
                    <label for="repassword">Repetir Contraseña:</label>
                    <input type="password" id="repassword" name="repassword" placeholder="Repita su contraseña"/>
                </div>
                <button class="boton" type="button" id="anterior">Anterior</button>
                <input class="boton" type="submit" id="enviar" value="Enviar"/>
            </div>
        </form>
        <div>
            <p id="mensajeAlerta">MAlerta</p>        
        </div>
    </main> 
    
    
    <footer>
        <a href="#">Sobre nosotros</a>
        <a href="#">Condiciones legales</a>
        <a href="#">Contacto</a>
    </footer>
    <script src="javascript/jquery-4.0.0.min.js"></script>
    <script src="javascript/registro.js"></script>

</body>
</html>