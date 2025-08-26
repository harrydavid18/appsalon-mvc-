<?php

namespace Classes;
use PHPMailer\PHPMailer\PHPMailer;


class Email {

    //atributos
    public $email;
    public $nombre;
    public $token;

    // constructor
    public function __construct($email, $nombre, $token){
        $this->email = $email;
        $this->nombre = $nombre;
        $this->token = $token;
    }

    //Metodos

    public function enviarConfirmacion(){

        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@salon.com');
        $mail->addAddress('usuario@ejemplo.com','AppSalon.com');
        $mail->Subject = 'Confirma tu cuenta';
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';


        // usando html
        $contenido = "<html>";
        $contenido .= "<p><strong>Hola " . $this->nombre ."</strong> Has creado tu cuenta en App salon, solo debes confirmarla presionando el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/confirmar-cuenta?token=" .$this->token . "'>Confirmar Cuenta</a></p>";
        $contenido .= "<p>Si tu no solicitaste esta cuenta, puedes ignorar este mensaje</p>";
        $contenido .= "</html>";

        //Cargando el cuerpo del correo
        $mail->Body = $contenido;
        $enviado = $mail->send();
    }

    public function enviarInstruccionesPassword(){
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['EMAIL_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['EMAIL_PORT'];
        $mail->Username = $_ENV['EMAIL_USER'];
        $mail->Password = $_ENV['EMAIL_PASS'];

        $mail->setFrom('cuentas@salon.com');
        $mail->addAddress('usuario@ejemplo.com','AppSalon.com');
        $mail->Subject = 'Restablece tu password';
        $mail->isHTML(true);
        $mail->CharSet = 'UTF-8';


        // usando html
        $contenido = "<html>";
        $contenido .= "<p>Hola<strong> " . $this->nombre ."</strong> Has solicitado cambio de contraseña, solo debes confirmarla presionando el siguiente enlace</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV['APP_URL'] . "/recuperar-password?token=" .$this->token . "'>Restablecer password</a></p>";
        $contenido .= "<p>Si tu no solicitaste esta cuenta, puedes ignorar este mensaje</p>";
        $contenido .= "</html>";

        //Cargando el cuerpo del correo
        $mail->Body = $contenido;
        $enviado = $mail->send();
    }
}