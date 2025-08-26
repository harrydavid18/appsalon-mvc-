<?php

namespace Controllers;

use Model\Cita;
use Model\CitaServicio;
use Model\Servicio;

class ApiController{
    public static function index(){
        $servicios = Servicio::all(); // trae un arreglo con todos los objetos de servicios que trae la base de datos
        echo json_encode($servicios);
    }

    public static function guardar(){
        // aqui se usa cuando se llama a esta api mediante el metodo POST, hay que entender que cuando se llama a una API podemos llamarlo mediante diferentes metodos
        // osea que en la peticion JS envia los datos, y el servidor los recibe, esos datos se guardan y se envia un json con los datos preparados
        // JS envia datos mediante el metodo POST y php retorna el json

        //alamacena la cita y devuelve el ID 
        $cita = new Cita($_POST);
        $resultado = $cita->guardar(); // resultado al guardar nos  devuelve el autoincremental que se asigno y el resultado si es false o true

        /*$respuesta = ['cita' => $cita];  de esta manera podemos ver que se envia desde JS*/

        //Almacena los servicios mediante el id de la cita
        $idServicios = explode(",",$_POST['servicios']); // explode trae un arreglo atraves de un string
        foreach($idServicios as $idServicio){
            $args = [
                'citaId' => $resultado['id'], // del arreglo asociativo traeme el id
                'servicioId' => $idServicio
            ];
            $citaServicio = new CitaServicio($args); // como se desea guardar cada servicio Id en cada iteracion se crea un objeto con el id del servicio correspondiente y este se guarda en la tabla
            $citaServicio->guardar();
        } 

        echo json_encode(['resultado' => $resultado]); // convierte el arreglo asociativo a un json 
        
        
    }

    public static function eliminar(){
        
        if($_SERVER['REQUEST_METHOD'] === 'POST'){
            $cita = Cita::find($_POST['id']);
            $cita->eliminar();
            
            header('Location:' . $_SERVER['HTTP_REFERER']); //$_SERVER['HTTP_REFERER' |me permite ver desde que pagina llegamos a la actual, en este caso lo usamos para regresar  
        }
    }
}