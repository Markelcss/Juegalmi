<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include 'bbdd.php';

$mensaje = '';
$error = '';

// Cargar categorías para el menú
$todasCategorias = get_categorias();

// Procesar formulario
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
	$titulo = trim($_POST['titulo'] ?? '');
	$descripcion = trim($_POST['descripcion'] ?? '');
	$precio = trim($_POST['precio'] ?? '');
	$id_categoria = trim($_POST['id_categoria'] ?? '');
	$imagen = trim($_POST['imagen'] ?? '');
	$enlace = trim($_POST['enlace'] ?? '');

	if ($titulo === '' || $descripcion === '' || $precio === '' || $id_categoria === '') {
		$error = 'Título, descripción, precio y categoría son obligatorios';
	} elseif (!is_numeric($precio) || $precio <= 0) {
		$error = 'El precio debe ser un número positivo';
	} elseif (!is_numeric($id_categoria) || $id_categoria <= 0) {
		$error = 'Debes seleccionar una categoría válida';
	} else {
		$resultado = crear_juego($titulo, $descripcion, $precio, $id_categoria, $imagen, $enlace);
		if ($resultado['ok']) {
			$mensaje = 'Juego añadido correctamente';
		} else {
			$error = 'Error al añadir juego: ' . htmlspecialchars($resultado['error'], ENT_QUOTES, 'UTF-8');
		}
	}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>JuegoAlmi - Añadir Juego</title>
	<meta name="description" content="Página para añadir juegos"/>
	<meta name="keywords" content="tienda,juegos,bilbao"/>

	<link rel="stylesheet" href="css/styleflex.css"/>
	<link rel="stylesheet" href="css/registro.css"/>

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
		<h2>Añadir Juego</h2>

		<form id='formulario' method='post' action='añadirJuego.php'>
			<div class='parformulario'>
				<label for='titulo'>Título:</label>
				<input type='text' id='titulo' name='titulo' placeholder='Escribe el título del juego' required>
			</div>
			<div class='parformulario'>
				<label for='descripcion'>Descripción:</label>
				<textarea id='descripcion' name='descripcion' placeholder='Escribe la descripción del juego' required></textarea>
			</div>
			<div class='parformulario'>
				<label for='precio'>Precio:</label>
				<input type='number' id='precio' name='precio' placeholder='Escribe el precio' step='0.01' min='0' required>
			</div>
			<div class='parformulario'>
				<label for='id_categoria'>Categoría:</label>
				<select name='id_categoria' id='id_categoria' required>
					<option value='' disabled selected>Selecciona una categoría</option>
					<?php for ($i = 0; $i < sizeof($todasCategorias); $i++): ?>
						<option value='<?php echo $todasCategorias[$i]['idCategoria']; ?>'>
							<?php echo $todasCategorias[$i]['nombre']; ?>
						</option>
					<?php endfor; ?>
				</select>
			</div>
			<div class='parformulario'>
				<label for='imagen'>URL de la imagen:</label>
				<input type='text' id='imagen' name='imagen' placeholder='URL de la imagen del juego'>
			</div>
			<div class='parformulario'>
				<label for='enlace'>Enlace:</label>
				<input type='text' id='enlace' name='enlace' placeholder='Enlace a más información'>
			</div>
			<input class='boton' type='submit' value='Añadir Juego'>
		</form>
	</main>

	<footer>
		<a href="#"> Sobre nosotros</a>
		<a href="#"> Condiciones legales</a>
		<a href="#"> Contacto</a>
	</footer>
</body>
</html>
