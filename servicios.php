<?php
function get_juegoscategoria_json($idCategoria)
{
    include 'bbdd.php';
    $juegos = get_juegos_categoria($idCategoria);
    echo json_encode($juegos);
}
function get_detalles_juego_json($idJuego)
{
    $mysqli = new mysqli("127.0.0.1", "admin", "Almi123", "juegalmi");
    if ($mysqli->connect_errno) {
        echo json_encode(array());
        return;
    }

    $sql = "SELECT id_juego, titulo, descripcion, precio, imagen, enlace, id_categoria FROM juego WHERE id_juego = ?";
    $sentencia = $mysqli->prepare($sql);
    if (!$sentencia) {
        echo json_encode(array());
        return;
    }

    if (!$sentencia->bind_param("i", $idJuego) || !$sentencia->execute()) {
        echo json_encode(array());
        return;
    }

    $id = null;
    $titulo = null;
    $descripcion = null;
    $precio = null;
    $imagen = null;
    $enlace = null;
    $idCategoria = null;

    $sentencia->bind_result($id, $titulo, $descripcion, $precio, $imagen, $enlace, $idCategoria);

    if ($sentencia->fetch()) {
        echo json_encode(array(
            'idJuego' => $id,
            'titulo' => $titulo,
            'descripcion' => $descripcion,
            'precio' => $precio,
            'imagen' => $imagen,
            'enlace' => $enlace,
            'idcategoria' => $idCategoria
        ));
        return;
    }

    echo json_encode(array());
}

if (isset($_SERVER['HTTP_ORIGIN'])) {

    header("Access-Control-Allow-Origin: {$_SERVER['HTTP_ORIGIN']}");
    header("Access-Control-Allow-Credentials: true");
    header("Access-Control-Max-Age: 86400");
   
}
if($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {

    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_METHOD'])) {
        header("Access-Control-Allow-Methods: GET, POST, DELETE,PUT, OPTIONS");
    }
    if (isset($_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']))  {
        header("Access-Control-Allow-Headers: {$_SERVER['HTTP_ACCESS_CONTROL_REQUEST_HEADERS']}");

    }
    exit(0);       


}

header('Content-Type: application/json');

if (!isset($_POST['function'])) {
    echo json_encode(array());
    exit;
}

$function = $_POST['function'];

if($function == 'juegosCategoria') {
    $idCategoria = isset($_POST['IdCategoria']) ? (int) $_POST['IdCategoria'] : 0;
    get_juegoscategoria_json($idCategoria);
    exit;
}

if($function == 'detallesJuego') {
    $idJuego = isset($_POST['IdJuego']) ? (int) $_POST['IdJuego'] : 0;
    get_detalles_juego_json($idJuego);
    exit;
}
echo json_encode(array());

?>