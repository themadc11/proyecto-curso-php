<?php
class EnlacesPaginasModelo{
    //METODO PARA GESTIONAR ENLACES
    public function enlacesPaginas($enlace){
        //VALIDACION DE ENLACES (Lista Blanca)
        if($enlace == 'inicio' || 
            $enlace == 'registrar' ||
            $enlace == 'usuario' ||
            $enlace == 'ingresar' ||
            $enlace == 'editar' ||
            $enlace == 'editarambiente' ||
            $enlace == 'ambienteRegistrar' ||
            $enlace == 'ambiente' ||
            $enlace == 'salir'){
                $modulo = 'views/modules/' . $enlace . '.php';
        }
        elseif($enlace == 'ok-usu'){
            $modulo = 'views/modules/registrar.php';
        }
        else{
            $modulo = 'views/modules/errorpagina.php';
        }
        return $modulo;
    }
    
}
?>