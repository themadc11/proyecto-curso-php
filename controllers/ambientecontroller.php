<?php
class AmbienteController
{
    #METODO PARA REGISTRAR AMBIENTES
    public function registrarAmbienteControlador()
    {
        if (
            isset($_POST['nombreAmbiente']) &&
            isset($_POST['tipoAmbiente']) &&
            isset($_POST['observacion'])
        ) {
            if (
                !empty($_POST['nombreAmbiente']) &&
                !empty($_POST['tipoAmbiente']) &&
                !empty($_POST['observacion'])
            ) {
                $datos = array(
                    'nombreAmbiente' => $_POST['nombreAmbiente'],
                    'tipoAmbiente' => $_POST['tipoAmbiente'],
                    'observacion' => $_POST['observacion']
                );

                #instanciar clase
                $ambienteModelo = new AmbienteModelo();
                if ($ambienteModelo->registrarAmbienteModelo($datos) == 'success') {
                    header('location:index.php?action=ambiente&msg=ok');
                    exit();
                } else {
                    header('location:index.php?action=ambiente&msg=er-ins');
                    exit();
                }

            } else {
                header('location:index.php?action=ambienteRegistrar&msg=fal');
                exit();
            }
        }
    }

    //METODO PARA LISTAR AMBIENTES
    public function listarAmbienteControlador()
    {
        $ambienteModelo = new AmbienteModelo();
        $resultado = $ambienteModelo->listarAmbienteModelo();
        return $resultado;
    }

    #METODO PARA LISTAR UN AMBIENTES POR ID
    public function listarAmbienteIdControlador()
    {
        if (isset($_GET['idambiente'])) {
            $ambienteModelo = new AmbienteModelo();
            $ambiente = $ambienteModelo->listarAmbienteIdControlador($_GET['idambiente']);
            return $ambiente;
        }
    }

    #METODO PARA ACTUALIZAR AL AMBIENTES
    public function actualizarAmbienteControlador()
    {
        if (isset($_POST['editarambiente']) && isset($_POST['editartipo']) && isset($_POST['editarobservacion'])) {
            $datos = array(
                'nombreAmbiente' => $_POST['editarambiente'],
                'tipoAmbiente' => $_POST['editartipo'],
                'observacion' => $_POST['editarobservacion'],
                'idambiente' => $_POST['idambiente'],
            );
            $ambienteModelo = new AmbienteModelo();
            $respuesta = $ambienteModelo->actualizarAmbienteModelo($datos);
            if ($respuesta == 'success') {
                header('location:index.php?action=ambiente&msg=up-ok');
                exit();
            } else {
                header('location:index.php?action=ambiente&msg=up-err');
                exit();
            }
        }
    }

    #METODO PARA ELIMINAR AMBIENTE
    public function eliminarAmbienteControlador()
    {
        if (isset($_GET['idambiente']) && isset($_GET['op'])) {
            $ambienteModelo = new AmbienteModelo();
            $respuesta = $ambienteModelo->eliminarAmbienteModelo($_GET['idambiente']);
            header('location:index.php?action=ambiente&msg=' . $respuesta);
            exit();
        }
    }
}