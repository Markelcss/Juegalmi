<?php
session_start();
include 'bbdd.php';

$error = '';
if (isset($_SESSION['error'])) {
    $error = $_SESSION['error'];
    unset($_SESSION['error']);
}

// Cargar categorías para el menú
$todasCategorias = get_categorias();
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
	<link rel="stylesheet" href="css/login.css"/>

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

		<?php include 'menu.php'; ?>
	</header>

	<main>
		<h2>Login</h2>
		<?php
		if (isset($_GET['loginIncorrecto']))  {
			echo "<p style='color: red;'>Email o contraseña incorrectos. Por favor, inténtalo de nuevo.</p>";
		}
		?>

		<?php
			echo "<form id='formulario' method='post' action='iniciosesion.php'>";
			echo "<div class='parformulario'>";
			echo "<label for='email'>Email:</label>";
			echo "<input type='email' id='email' name='email' placeholder='Escribe tu email' required>";
			echo "</div>";
			echo "<div class='parformulario'>";
			echo "<label for='password'>Contraseña:</label>";
			echo "<input type='password' id='password' name='password' placeholder='Escribe tu contraseña' required>";
			echo "</div>";
			echo "<input class='boton' type='submit' value='Enviar'>";
			echo "</form>";
		?>
	</main>

	<footer>
		<a href="#"> Sobre nosotros</a>
		<a href="#"> Condiciones legales</a>
		<a href="#"> Contacto</a>
	</footer>
</body>
</html>
