<?php

namespace Model;

class Servicio extends ActiveRecord {
    // base de datos
    protected static $tabla = 'servicios';
    protected static $columnasDB = ['id','nombre','precio'];

    //atributos
    public $id;
    public $nombre;
    public $precio; 

    public function __construct($args= []){
        $this->id = $args['id'] ?? null;
        $this->nombre = $args['nombre'] ?? null;
        $this->precio = $args['precio'] ?? null;

    }

    // metodos
    public function validar() {
        if(!$this->nombre){
            self::$alertas['error'][] = 'El Nombre del servicio es obligatorio';
        }
        if(!$this->precio){
            self::$alertas['error'][] = 'El Precio del servicio es obligatorio';
        }
        if(!is_numeric($this->precio)){
            self::$alertas['error'][] = 'El Precio debe ser un número';
        }

        return self::$alertas;
    }
}