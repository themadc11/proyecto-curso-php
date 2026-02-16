<?php
ob_start();

define('BASE_URL','http://localhost/proyectoseguridad/');

//Controladores
require_once 'controllers/controlador.php';
require_once 'controllers/usuariocontroller.php';
require_once 'controllers/ambientecontroller.php';

//Modelos
require_once 'models/enlacespaginamodelo.php';
require_once 'models/usuariomodelo.php';
require_once 'models/ambientemodelo.php';

$controlador = new Controlador();
$controlador-> cargarTempleate();

// echo phpinfo();

ob_flush();