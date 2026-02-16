<?php
class EnlacesPaginasModelo
{
    //METODO PARA GESTIONAR ENLACES
    public function enlacesPaginas($enlace, $carpeta = null)
    {
        //Ruta base de las views//
        $basePhat = 'views/modules/';
        $ruta = "{$basePhat}{$enlace}";

        //Verificar si existe carpeta//
        if (isset($carpeta)) {
            $ruta .= "/{$carpeta}";
        }

        $ruta .= '.php';
        //verificar si existe la ruta//
        if (!file_exists($ruta)) {
            $ruta = $basePhat . 'errorpagina.php';
        }

        return $ruta;
    }
}
