<?php
session_start();
include 'bbdd.php';


$idCategoria = isset($_GET['id']) ? (int)$_GET['id'] : 0;

$categorias = get_categorias();
$juegos = $idCategoria > 0 ? get_juegos_categoria($idCategoria) : array();

$nombreCategoria = '';
foreach ($categorias as $cat) {
		if ((int)$cat['idCategoria'] === $idCategoria) {
				$nombreCategoria = $cat['nombre'];
				break;
		}
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Género: <?php echo htmlspecialchars($nombreCategoria ?: 'Todos', ENT_QUOTES, 'UTF-8'); ?></title>
	<meta name="description" content="Página de una tienda de videojuegos"/>
	<meta name="keywords" content="tienda,juegos,bilbao"/>
	<link rel="stylesheet" href="css/styleflex.css" />
	<link rel="stylesheet" href="css/portada.css" />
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
		include 'menu.php'; 
		?>


	</header>

	<main>
		<h2>
			<?php echo $idCategoria > 0 ? 'Género: ' . htmlspecialchars($nombreCategoria, ENT_QUOTES, 'UTF-8') : 'Selecciona un género'; ?>
		</h2>

		<?php if ($idCategoria <= 0): ?>
			<p>No se ha indicado un género válido.</p>
		<?php elseif (empty($juegos)): ?>
			<p>No hay juegos en este género.</p>
		<?php else: ?>
			<?php
				echo "<div class='Imagenes'>";
				for ($i = 0; $i < count($juegos); $i++) {
					$j = $juegos[$i];
					echo "<div class='Juego'>";
					echo "<figure>";
					echo "<img src='" . $j['imagen'] . "' alt='Portada del " . $j['titulo'] . "'/>";
					echo "<figcaption>Portada del " . $j['titulo'] . "</figcaption>";
					echo "</figure>";
					echo "<h3>" . $j['titulo'] . "</h3>";
					echo "<p>" . $j['descripcion'] . "</p>";
					echo "<div>";
					echo "<p>Venta desde: <time>14:00</time>";
					echo "<address>Lehendakari Aguirre 21, Bilbao</address>";
					echo "Precio: <span>" . $j['precio'] . "</span>";
					echo "<a href='" . $j['enlace'] . "' target='_blank'>Mas información...</a>";
					echo "</div>";
					echo "</div>";
				}
				echo "</div>";
			?>
		<?php endif; ?>
	</main>
</body>
</html>
