<?php
session_start();

$usuario = $_POST['usuario'];
$password = $_POST['password'];

if ($usuario === 'administrador' && $password === 'asd') {
    $_SESSION['rol'] = 'admin';
    header("Location: dashboard.php");
} 
elseif ($usuario === 'cliente' && $password === '123') {
    $_SESSION['rol'] = 'cliente';
    header("Location: productos.php");
} 
else {
    header("Location: index.php?error=1");
}
exit();
?>