<?php
session_start();
if (!isset($_SESSION['usuario'])) {
    header("Location: login.php");
    exit;
}
include_once 'bbdd.php';
$idJuego = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($idJuego > 0) {
    $resultado = eliminar_juego($idJuego);
    if ($resultado) {
        header("Location: GestionJuegos.php?mensaje=Juego eliminado correctamente");
        exit;
    } else {
        header("Location: GestionJuegos.php?error=Error al eliminar el juego");
        exit;
    }
}
?>          