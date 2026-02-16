<?php

class Controlador{
    public function cargarTempleate(){
    include 'views/template.php';
}

//METODO PARA GESTIONAR LOS ENLACES
public function enlacesPaginasControlador(){
    if(isset($_GET['action'])){
        $enlace = $_GET['action'];
    }
    else{
        $enlace = 'inicio';
    }
    // echo "Enlace es: " . $enlace;
    $respuesta = new EnlacesPaginasModelo();

    include($respuesta->enlacesPaginas($enlace));
    }
        
}


?>