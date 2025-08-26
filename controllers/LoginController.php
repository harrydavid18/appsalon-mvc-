<?php

namespace Controllers;

use Classes\Email;
use Model\Usuario;
use MVC\Router;

class LoginController{

    public static function login(Router $router){
        $alertas = [];

        $auth = new Usuario(($_POST)); // se usa para cuando no hay metodo post se da un objeto vacio

        if($_SERVER["REQUEST_METHOD"] === "POST"){
                
            $auth = new Usuario($_POST);
            $alertas = $auth->validarLogin();

            if(empty($alertas)){
                //comprobar que exista el usuario
                $usuario = Usuario::where('email',$auth->email);

                if($usuario){
                    //Verificar el password
                    if($usuario->comprobarPasswordAndVerificado($auth->password)){
                        // autenticar el usuario
                        session_start();

                        $_SESSION['id'] = $usuario->id;
                        $_SESSION['usuario'] = $usuario->nombre . " " . $usuario->apellido;
                        $_SESSION['email'] = $usuario->email;
                        $_SESSION['login'] = true;

                        //redireccionamiento
                        if($usuario->admin === "1"){
                            $_SESSION['admin'] = $usuario->admin ?? null;
                            header("Location: admin");
                        }else{
                            header("Location: cita");
                        }
                    }

                }else{
                    Usuario::setAlerta('error','Usuario no encontrado');
                }
            }
        }
        
        $alertas = Usuario::getAlertas();
        $router->render('auth/login',[
            'alertas' => $alertas,
            'auth' => $auth
        ]);
    }
    public static function logout(){
        if(session_status() === PHP_SESSION_NONE){
            session_start();   
        }
        
        $_SESSION = []; // ponemos el arreglo aosicativo de session vacio

        header('Location: /');
    }

    public static function olvide(Router $router){
        $alertas = [];

        if($_SERVER["REQUEST_METHOD"] == "POST"){
            
            $auth = new Usuario($_POST);
            $alertas = $auth->validarEmail();

            if(empty($alertas)){
                $usuario = Usuario::where('email',$auth->email);

                if($usuario && $usuario->confirmado === "1"){
                    //generar un token para enviar por email
                    
                    $usuario->crearToken();
                    $usuario->guardar();

                    //enviar correo

                    $email= new Email($usuario->email, $usuario->nombre, $usuario->token);
                    $email->enviarInstruccionesPassword();

                    //alerta de exito
                    Usuario::setAlerta('exito', 'Revisa tu email');

                }else{
                    Usuario::setAlerta('error', 'El usuario no existe o no esta confirmado');
                    ;
                }
            }
        }

        $alertas = Usuario::getAlertas();
        $router->render('auth/olvide-password', [
            'alertas' => $alertas
        ]);
    }
    public static function recuperar(Router $router){
        
        $alertas = [];
        $error = false;
        $token = s($_GET["token"]);

        // buscar usuario por su token
        $usuario = Usuario::where("token", $token);

        if(empty($usuario)){
            Usuario::setAlerta("error", "Token No Válido");
            $error = true;
        }

        if($_SERVER["REQUEST_METHOD"] === "POST"){
            // leer el nuevo password y guardarlo
            $password = new Usuario($_POST); // trae todo el objeto Usuario pero solo se llena el campo de password

            $alertas = $password->validarPassword();

            if(empty($alertas)){
                $usuario->password = "";
                $usuario->password = $password->password;
                $usuario->hashPassword();
                $usuario->token = "";


                $resultado = $usuario->guardar();
                if($resultado){
                    header("Location: /");
                }
                

                
            }
        }

        $alertas = Usuario::getAlertas();

        $router->render('auth/recuperar-password',[
            'alertas'=>$alertas,
            'error' => $error
        ]);
        
    }

    public static function crear(Router $router){
        
        // instanciando del modelo usuarios de manera vacia
        $usuario = new Usuario; 

        //alertas vacias
        $alertas = [];
        if($_SERVER["REQUEST_METHOD"] === "POST"){
            
            $usuario->sincronizar($_POST); // crea una clase

            $alertas = $usuario->validarNuevaCuenta();

            //revisar que alertas este vacio
            if(empty($alertas)){
                $resultado = $usuario->existeUsuario();

                if($resultado->num_rows){
                    $alertas = Usuario::getAlertas();
                }else{

                    //Hashear password
                    $usuario->hashPassword();
                    
                    //generar un toquen unico
                    $usuario->crearToken();

                    //enviar el email
                    $email = new Email($usuario->email, $usuario->nombre, $usuario->token);

                    $email->enviarConfirmacion();

                    //Crear el usuario
                    
                    $resultado = $usuario->guardar();

                    if($resultado){
                        header('Location: /mensaje');
                    }
                    
                }
            }
        }

        // renderizado de pagina
        $router->render('auth/crear-cuenta',[
            'usuario' => $usuario,
            'alertas' => $alertas
        ]);
    }

    public static function mensaje(Router $router){

        $router->render('auth/mensaje');
    }

    public static function confirmar(Router $router){
        $alertas = [];
        
        $token = s($_GET['token']);

        $usuario = Usuario::where('token', $token);

        if(empty($usuario)){
            //Mensaje de error
            Usuario::setAlerta('error','Token no valido');
        }else{
            // modificar al usuario confirmado
            $usuario->confirmado = "1";
            $usuario->token = "";
            $usuario->guardar();

            //agregar al arreglo de alertas
            Usuario::setAlerta('exito','Cuenta comprobada exitosamente');
        }

        //obtener el arreglo de alertas
        $alertas = Usuario::getAlertas();

        $router->render('auth/confirmar-cuenta',[
            'alertas' => $alertas
        ]);
    }
}


