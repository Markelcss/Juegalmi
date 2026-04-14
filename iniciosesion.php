<?php
session_start();
include_once 'bbdd.php';

$usu = login_($_POST['email'], $_POST['password']);
$login_correcto = isset($usu['usuario']['email']);

if ($login_correcto) {
    $_SESSION['usuario'] = $usu['usuario'];
    header('Location: index.php');
    exit;
} else {
    $_SESSION['error'] = 'Email o contraseña incorrectos';
    header('Location: login.php?loginIncorrecto=1');
    exit;
}
?>