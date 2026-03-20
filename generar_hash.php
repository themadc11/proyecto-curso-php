<?php
$password = "hola12345"; // la contraseña que quieras usar
$claveEncriptada = crypt($password, '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
echo $claveEncriptada;
?>