<?php
#IMPORTACION DE LA CONEXION A LA BASE DE DATOS
include_once 'conexion.php';

class UsuarioModelo extends Conexion
{
    #METODO PARA INSERTAR USUARIOS(CREATE)
    public function registrarUsuarioModelo($datos)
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

        if ($resultado) {
            return "success";
        } else {
            return "error";
        }
    }

    #METODO PARA INGRESAR USUARIO / INICIAR SESION
    public function ingresarUsuarioModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * from usuario where nombre = :nombre");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->execute();
        $resultado = $stmt->fetch(); // Asignar a variable primero
        $stmt = null;
        $pdo = null;
        return $resultado; // Retornar después de cerrar conexiones
    }

    //METODO PARA LISTAR USUARIOS
    public function listarUsuariosModelo()
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("SELECT * FROM usuario ORDER BY id desc");
        $stmt->execute();
        $resultado = $stmt->fetchAll();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    #METODO PARA LISTAR UN SOLO USUARIO POR ID 
    public function listarUsuarioIdControlador($id)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("select * from usuario where id = :id");
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->execute();
        $resultado = $stmt->fetch();
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    #METODO PARA ACTUALIZAR USUARIO
    public function actualizarUsuarioModelo($datos)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare("update usuario SET nombre = :nombre, email = :email, password = :clave, intentos = :intentos where id = :id");
        $stmt->bindParam(':nombre', $datos['nombre'], PDO::PARAM_STR);
        $stmt->bindParam(':email', $datos['email'], PDO::PARAM_STR);
        $stmt->bindParam(':clave', $datos['clave'], PDO::PARAM_STR);
        $stmt->bindParam(':intentos', $datos['intentos'], PDO::PARAM_INT);
        $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $resultado = 'success';
        } else {
            $resultado = 'error';
        }
        $stmt = null;
        $pdo = null;
        return $resultado;
    }

    #METDOD PARA ELIMINAR USUARIO
    public function eliminarUsuarioModelo($id)
    {
        $pdo = $this->conectar();
        $stmt = $pdo->prepare('DELETE FROM usuario WHERE id = :id');
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);

        if ($stmt->execute()) {
            //verficar si se elimino el registro//
            if ($stmt->rowCount() > 0) {
                $respuesta = 'success';
            } else {
                $respuesta = 'error';
            }
        } else {
            $respuesta = 'error';
        }

        $stmt = null;
        $pdo = null;
        return $respuesta;
        // Eliminar esta línea: if($respuesta);
    }


    ///ACTUALIZAR INTENTOS FALLIDOS//
    public function actualizarIntentosUsuarioModelo($datos)
    {
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("UPDATE usuario SET intentos = :intentos WHERE id = :id");
            $stmt->bindParam(':intentos', $datos['intentos'], PDO::PARAM_INT);
            $stmt->bindParam(':id', $datos['id'], PDO::PARAM_INT);
            $respuesta = $stmt->execute();
            $stmt = null;
            $pdo = null;

            if ($respuesta) {
                return 'success';
            } else {
                return 'error';
            }
        } catch (PDOException $e) {
            return 'errorconexion';
        }
    }

    //VALIDAR USUARIO AJAX//
    public function validarUsuarioModelo($datos)
    {
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT nombre FROM `usuario` WHERE nombre = :nombre");
            $stmt->bindParam(':nombre', $datos, PDO::PARAM_STR);
            $stmt->execute(); // Corregir: $stmt en lugar de $STMT
            $usuario = $stmt->fetch();
            $stmt = null;
            $pdo = null;
            return $usuario;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
     //VALIDAR email AJAX//
    public function validarUsuarioEmailModelo($dato)
    {
        try {
            $pdo = $this->conectar();
            $stmt = $pdo->prepare("SELECT email FROM `usuario` WHERE email = :email");
            $stmt->bindParam(':email', $dato, PDO::PARAM_STR);
            $stmt->execute(); // Corregir: $stmt en lugar de $STMT
            $email = $stmt->fetch();
            $stmt = null;
            $pdo = null;
            return $email;
        } catch (PDOException $e) {
            return $e->getMessage();
        }
    }
} // Fin de la clase