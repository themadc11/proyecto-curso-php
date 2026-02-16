<?php
class UsuarioController
{
    #METODO PARA REGISTRAR USUARIOS
    public function registrarUsuarioControlador()
    {
        if (
            isset($_POST['nombreRegistro']) ||
            isset($_POST['emailRegistro']) ||
            isset($_POST['claveRegistro'])
        ) {
            if (
                !empty($_POST['nombreRegistro']) &&
                !empty($_POST['emailRegistro']) &&
                !empty($_POST['claveRegistro'])
            ) {
                ///VALIDACION CON EXPRESIONES REGULARES///
                if (
                    preg_match("/^[A-Za-z]{1,12}+$/", $_POST['nombreRegistro']) &&
                    preg_match("/^[a-z0-9._%+\-]+@[a-z0-9.\-]+\.[a-z]{2,}$/", $_POST['emailRegistro']) &&
                    preg_match("/^(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{6,}$/", $_POST['claveRegistro'])
                ) {
                    $claveEncriptada = crypt($_POST['claveRegistro'], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
                    $datos = array(
                        'nombre' => $_POST['nombreRegistro'],
                        'email' => $_POST['emailRegistro'],
                        'clave' => $claveEncriptada,
                    );

                    #instanciar clase usuario modelo
                    $respuesta = new UsuarioModelo();
                    if ($respuesta->registrarUsuarioModelo($datos) == 'success') {
                        header('location:' . BASE_URL . 'usuarios/usuario/ok');
                        exit();
                    } else {
                        header('location:' . BASE_URL . 'usuarios/usuario/er-ins');
                        exit();
                    }
                } else {
                    header('location:' . BASE_URL . 'usuarios/registrar/fprg');
                    exit();
                }
            } else {
                header('location:' . BASE_URL . 'usuarios/registrar/fal');
                exit();
            }
        }
    }
    #METODO PARA INGRESAR USUARIOS / INICIAR SESION
    public function ingresarUsuarioControlador()
    {
        $maxIntentos = 2;
        if (isset($_POST['nombre']) && isset($_POST['clave'])) {
            $claveEncriptada = crypt($_POST['clave'], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
            $datos = array(
                'nombre' => $_POST['nombre'],
                'clave' => $claveEncriptada
            );
            #INSTANCIAR MODELO USUARIO  
            $usuarioModelo = new UsuarioModelo();
            $respuesta = $usuarioModelo->ingresarUsuarioModelo($datos);
            if (!empty($respuesta)) {

                $intentos = $respuesta['intentos'];
                if ($intentos < $maxIntentos) {
                    if ($respuesta['nombre'] == $_POST['nombre'] && $respuesta['password'] == $claveEncriptada) {
                        session_start();
                        $_SESSION['usuarioValido'] = true;
                        $_SESSION['nombreUsuario'] = $_POST['nombre'];
                        $datos = array(
                            'id' => $respuesta['id'],
                            'intentos' => 0
                        );
                        $resultado = $usuarioModelo->actualizarIntentosUsuarioModelo($datos);
                        header('location:' . BASE_URL . 'usuarios/usuario');
                        exit();
                    } else {
                        $resultado = 'ERR_usu';
                        $intentos++;
                        $datos = array(
                            'id' => $respuesta['id'],
                            'intentos' => $intentos
                        );
                        $usuarioModelo->actualizarIntentosUsuarioModelo($datos);
                    }
                } else {
                    $resultado = 'intentos';
                }
            } else {
                $resultado = 'exist_err';
            }
            if (isset($resultado)) {
                header('location:' . BASE_URL . 'usuarios/ingresar/' . $resultado);
                exit();
            }
        }
    }
    //METODO PARA LISTAR USUARIOS
    public function listarUsuariosControlador()
    {
        $usuarioModelo = new UsuarioModelo();
        $resultado = $usuarioModelo->listarUsuariosModelo();
        return $resultado;
    }
    #METODO PARA LISTAR UN USUARIO POR ID
    public function listarUsuarioIdControlador()
    {
        if (isset($_GET['op'])) {
            $id = $_GET['op'];
            $usuarioModelo = new UsuarioModelo();
            $usuario = $usuarioModelo->listarUsuarioIdControlador($id);
            return $usuario;
        }
    }
    #METODO PARA ACTUALIZAR AL USUARIO
    public function actualizarUsuarioControlador()
    {
        if (isset($_POST['editarnombre']) && isset($_POST['editaremail']) && isset($_POST['editarclave'])) {
            $claveEncriptada = crypt($_POST['editarclave'], '$2a$07$asxx54ahjppf45sd87a5a4dDDGsystemdev$');
            $datos = array(
                'nombre' => $_POST['editarnombre'],
                'email' => $_POST['editaremail'],
                'clave' => $claveEncriptada,
                'id' => $_POST['id'],
                'intentos' => 0

            );
            $usuarioModelo = new UsuarioModelo();
            $respuesta = $usuarioModelo->actualizarUsuarioModelo($datos);
            if ($respuesta == 'success') {
                header('location:' . BASE_URL . 'usuarios/usuario/ok-up');
                exit;
            } else {
                header('location:' . BASE_URL . 'usuarios/usuario/er-up');
                exit;
            }
        }
    }
    #METODO PARA ELIMINAR USUARIO
    public function eliminarUsuarioControlador()
    {
        if (isset($_GET['op'])) {
            $id = $_GET['op'];
            $usuarioModelo = new UsuarioModelo();
            $respuesta = $usuarioModelo->eliminarUsuarioModelo($id);

            if ($respuesta == 'success') {
                header('Location: ' . BASE_URL . 'usuarios/usuario/ok');
            } else {
                header('Location: ' . BASE_URL . 'usuarios/usuario/error');
            }
            exit();
        } else {
            echo "No se recibió el ID del usuario.";
        }
    }
    public function validarUsuarioControlador($datos)
    {
        $usuarioModelo = new UsuarioModelo();
        $respuesta = $usuarioModelo->validarUsuarioModelo($datos);
        if ($respuesta) {
            return 1;
        } else {
            return 0;
        }
    }
    public function validarUsuarioEmailControlador($dato)
    {
        $usuarioModelo = new UsuarioModelo();
        $respuesta = $usuarioModelo->validarUsuarioEmailModelo($dato);
        if ($respuesta) {
            return 1;
        } else {
            return 0;
        }
    }
}
