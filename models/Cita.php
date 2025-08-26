<?php
namespace Model;

class Cita extends ActiveRecord {
    //Base de datos
    protected static $tabla = 'citas';
    protected static $columnasDB = ['id', 'fecha', 'hora', 'usuarioId'];

    // atributos
    public $id;
    public $fecha;
    public $hora;
    public $usuarioId;

    // constructor
    public function __construct($args = []){

        // probar en postman en la configuracion de body
        $this->id = $args["id"] ?? null;
        $this->fecha = $args["fecha"] ?? "";
        $this->hora = $args["hora"] ?? "";
        $this->usuarioId = $args["usuarioId"] ?? "";
         
    }
}