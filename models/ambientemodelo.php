<?php
#IMPORTACION DE LA CONEXION A LA BASE DE DATOS
include_once 'conexion.php';

class AmbienteModelo extends Conexion
{
    #METODO PARA INSERTAR USUARIOS(CREATE)
    public function registrarAmbienteModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("INSERT INTO ambiente (nombreAmbiente, tipoAmbiente, observacion) VALUES ( :nombreAmbiente, :tipoAmbiente, :observacion)");
        $stmt->BindParam(':nombreAmbiente', $datos['nombreAmbiente'], PDO::PARAM_STR);
        $stmt->BindParam(':tipoAmbiente', $datos['tipoAmbiente'], PDO::PARAM_STR);
        $stmt->BindParam(':observacion', $datos['observacion'], PDO::PARAM_STR);
        $resultado = $stmt->execute();
        //CERRAR CONEXIONES
        $stmt = null;
        $pdo = null;

        if($resultado){
            return "success";
        }
        else{
            return "error";
        }
    }
    //METODO PARA LISTAR USUARIOS
    public function listarAmbienteModelo(){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM ambiente ORDER BY idambiente desc");
        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    #METODO PARA LISTAR UN SOLO USUARIO POR ID 
    public function listarAmbienteIdControlador($idambiente){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("select * from ambiente where idambiente = :idambiente");
        $stmt->bindParam(':idambiente',$idambiente, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    #METODO PARA ACTUALIZAR USUARIO
    public function actualizarAmbienteModelo($datos){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("update ambiente SET nombreAmbiente = :nombreAmbiente, tipoAmbiente = :tipoAmbiente, observacion = :observacion where idambiente = :idambiente");
        $stmt->bindParam(':nombreAmbiente', $datos['nombreAmbiente'], PDO::PARAM_STR);
        $stmt->bindParam(':tipoAmbiente', $datos['tipoAmbiente'], PDO::PARAM_STR);
        $stmt->bindParam(':observacion', $datos['observacion'], PDO::PARAM_STR);
        $stmt->bindParam(':idambiente', $datos['idambiente'], PDO::PARAM_INT);
        $resultado = $stmt->execute();
        $stmt = null;
        $pdo = null;
        if($resultado){
            return'success';
        }
        else{
            return 'error';
        }
    }
    #METDOD PARA ELIMINAR USUARIO
    public function eliminarAmbienteModelo($idambiente) {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare('DELETE FROM ambiente WHERE idambiente = :idambiente');
        $stmt->bindParam(':idambiente', $idambiente, PDO::PARAM_INT);
        $respuesta = $stmt->execute();
        $stmt = null;
        $pdo = null;
        if($respuesta) {
            return 'success';
        }
        else {
            return 'error';
        }
    }
}
?>
