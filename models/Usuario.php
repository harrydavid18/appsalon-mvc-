<?php

namespace Model;

class Usuario extends ActiveRecord{

    // base de datos
    protected static $tabla = 'usuarios';
    protected static $columnasDB = ['id', 'nombre', 'apellido','email','admin', 'confirmado','password','telefono','token'];


    //atributos
    public $id;
    public $nombre;
    public $apellido;
    public $email;
    public $admin;
    public $confirmado;
    public $password;
    public $telefono;
    public $token;

    //constructor 
    public function __construct($args = []){
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? '';
        $this->apellido = $args['apellido'] ?? '';
        $this->email = $args['email'] ?? '';
        $this->admin = $args['admin'] ?? '0';
        $this->confirmado = $args['confirmado'] ?? '0';
        $this->password = $args['password'] ?? '';
        $this->telefono = $args['telefono'] ?? '';
        $this->token = $args['token'] ?? '';
    }

    //Metodos

    //mensajes de validacion

    public function validarNuevaCuenta(){
        if(!$this->nombre){
            self::$alertas['error'][] = 'El nombre es obligatorio';
        }
        if(!$this->apellido){
            self::$alertas['error'][] = 'El apellido es obligatorio';
        }
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }
        if(strlen($this->password) < 6){
            self::$alertas['error'][] = 'El password debe de contener almenos 6 caracteres';
        }

        return self::$alertas;
    }

    //validar si el usuario tiene una cuenta para iniciar session
    public function validarLogin(){
        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }
        if(!$this->password){
            self::$alertas['error'][] = 'El password es obligatorio';
        }

        return self::$alertas;
        
    }

    public function validarEmail(){

        if(!$this->email){
            self::$alertas['error'][] = 'El email es obligatorio';
        }

        return self::$alertas;

    }

    public function validarPassword(){
        if(!$this->password){
            self::$alertas['error'][] = 'El passwors es obligatorio';
        }

        if(strlen($this->password) < 6){
            self::$alertas['error'][] = "El password debe tener minimo 6 caracteres";
        }

        return self::$alertas;
    }

    //revisa si el usuario ya existe
    public function existeUsuario(){
        $query = " SELECT * FROM " . self::$tabla . " WHERE email = '" . $this->email ."' LIMIT 1 ";

        $resultado = self::$db->query($query);

        if($resultado->num_rows){
            self::$alertas['error'][] = 'El usuario ya esta registrado';
        }

        return $resultado;
    }

    public function hashPassword(){
        $this->password = password_hash($this->password, PASSWORD_BCRYPT);
    }

    public function crearToken(){
        $this->token = d(uniqid());
    }

    public function comprobarPasswordAndVerificado($password){
        //verificar password
        $resultado = password_verify($password, $this->password);

        if(!$resultado || !$this->confirmado){
            self::$alertas['error'][] = "Password incorrecto o tu cuenta no ha sido confirmada";
        }else{
            return true;
        }
    }


}