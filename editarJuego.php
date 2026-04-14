<?php
// Versión sencilla: carga un juego, muestra form y actualiza sin florituras
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}

include 'bbdd.php';

$mensaje = '';
$error = '';
$juego = null;
$categorias = get_categorias();

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id > 0) {
    $lista = get_all_juegos_y_categorias();
    foreach ($lista as $item) {
        if ($item['id_juego'] == $id) {
            $juego = $item;
            break;
        }
    }
}

if (!$juego) {
    $error = 'Juego no encontrado';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar juego</title>
    <link rel="stylesheet" href="css/styleflex.css" />
    <link rel="stylesheet" href="css/registro.css" />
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
    <h2>Editar Juego</h2>
    <?php if ($juego): ?>
    <form id="formulario" method="post" action="editarJuego.php?id=<?php echo $id; ?>">
        <input type="hidden" name="id" value="<?php echo $id; ?>">
        <div class="parformulario">
            <label>Título</label>
            <input type="text" name="titulo" value="<?php echo htmlspecialchars($juego['titulo']); ?>" required>
        </div>
        <div class="parformulario">
            <label>Descripción</label>
            <textarea name="descripcion" required><?php echo htmlspecialchars($juego['descripcion']); ?></textarea>
        </div>
        <div class="parformulario">
            <label>Precio</label>
            <input type="number" step="0.01" min="0" name="precio" value="<?php echo htmlspecialchars($juego['precio']); ?>" required>
        </div>
        <div class="parformulario">
            <label>Categoría</label>
            <select name="id_categoria" required>
                <option value="">Selecciona</option>
                <?php foreach ($categorias as $cat): ?>
                    <option value="<?php echo $cat['idCategoria']; ?>" <?php echo ($cat['idCategoria'] == $juego['idCategoria']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['nombre']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="parformulario">
            <label>Imagen (URL)</label>
            <input type="text" name="imagen" value="<?php echo htmlspecialchars($juego['imagen']); ?>">
        </div>
        <div class="parformulario">
            <label>Enlace</label>
            <input type="text" name="enlace" value="<?php echo htmlspecialchars($juego['enlace']); ?>">
        </div>
        <input class="boton" type="submit" value="Guardar">
    </form>
    <?php endif; ?>

    <?php
    // Procesa el envío debajo del formulario
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $juego) {
        $titulo = ($_POST['titulo'] ?? '');
        $descripcion = ($_POST['descripcion'] ?? '');
        $precio = ($_POST['precio'] ?? '');
        $id_categoria = ($_POST['id_categoria'] ?? '');
        $imagen = ($_POST['imagen'] ?? '');
        $enlace = ($_POST['enlace'] ?? '');

        if ($titulo === '' || $descripcion === '' || $precio === '' || $id_categoria === '') {
            $error = 'Rellena título, descripción, precio y categoría';
        } elseif (!is_numeric($precio) || $precio <= 0) {
            $error = 'Precio inválido';
        } else {
            $ok = actualizar_juego($id, $titulo, $descripcion, $precio, $id_categoria, $imagen, $enlace);
            if (!empty($ok['ok'])) {
                $mensaje = 'Guardado';
            } else {
                $error = 'Error al guardar';
            }
        }

        if ($mensaje) {
            echo '<p style="color: green;">' . htmlspecialchars($mensaje) . '</p>';
        } elseif ($error) {
            echo '<p style="color: red;">' . htmlspecialchars($error) . '</p>';
        }
    }
    ?>
</main>
</body>
</html>
