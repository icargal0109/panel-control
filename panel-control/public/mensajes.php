<?php

session_start();
if(!isset($_SESSION['usuario'])){
    header('Location: index.php');
}

$titulo='Mensajes';
$vista='mensajes';

require '../includes/mensajes.php';

require '../html/plantilla.html.php';