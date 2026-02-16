<?php
#IMPORTACION DE LA CONEXION A LA BASE DE DATOS
include_once 'conexion.php';

class UsuarioModelo extends Conexion
{
    #METODO PARA INSERTAR USUARIOS(CREATE)
    public function registrarUsuarioModelo($datos, $tabla)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("INSERT INTO usuario (nombre, email, password) values(:nombre, :email, :clave)");
        $stmt->BindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->BindParam(':email', $datos['email'], PDO::PARAM_STR);
        $stmt->BindParam(':clave', $datos['clave'], PDO::PARAM_STR);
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
    #METODO PARA INGRESAR USUARIO / INICIAR SESION
    public function ingresarUsuarioModelo($datos){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT nombre, password from usuario where nombre = :nombre");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->execute();
        return $stmt ->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    //METODO PARA LISTAR USUARIOS
    public function listarUsuariosModelo(){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuario ORDER BY id desc");
        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    #METODO PARA LISTAR UN SOLO USUARIO POR ID 
    public function listarUsuarioIdControlador($id){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("select * from usuario where id = :id");
        $stmt->bindParam(':id',$id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }
    #METODO PARA ACTUALIZAR USUARIO
    public function actualizarUsuarioModelo($datos){
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("update usuario SET nombre = :nombre, email = :email, password = :clave where id = :id");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
        $stmt->bindParam(':clave', $datos['clave'], PDO::PARAM_STR);
        $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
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
    public function eliminarUsuarioModelo($id) {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare('DELETE FROM usuario WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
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
