<?php
namespace Clases;

use PHPMailer\PHPMailer\PHPMailer;

class Correo {
    protected $correo;
    protected $nombre;
    protected $token;

    public function __construct($correo, $nombre, $token){
        $this->correo = s($correo);
        $this->nombre = s($nombre);
        $this->token = s($token);
    }

    public function enviar_confirmacion(){
        // Looking to send emails in production? Check out our Email API/SMTP product!
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['CORREO_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['CORREO_PUERTO'];
        $mail->Username = $_ENV['CORREO_USUARIO'];
        $mail->Password = $_ENV['CORREO_PASSWORD'];

        $mail->setFrom("juansanmartin180499@gmail.com", "UpTask");
        $mail->addAddress($this->correo, "uptask.com");
        $mail->Subject = "Confirma tu cuenta";

        $mail->isHTML(TRUE);
        $mail->CharSet = "UTF-8";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $contenido = "<html>";
        $contenido .= "<p>Hola <strong>" . $this->nombre . "</strong>, Has creado una cuenta en UpTask, confirma la cuenta haciendo click en el siguiente enlace.</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV["APP_URL"] . "/cuenta/confirmacion?token=" . $this->token . "'>Confirma tu cuenta</a></p>";
        $contenido .= "<p>Si tú no creaste esta cuenta, puedes ignorar este mensaje.</p>";
        $contenido .= "</html>";

        $mail->Body = $contenido;
        $mail->send();
    }

    public function recuperar_cuenta(){
        // Looking to send emails in production? Check out our Email API/SMTP product!
        $mail = new PHPMailer();
        $mail->isSMTP();
        $mail->Host = $_ENV['CORREO_HOST'];
        $mail->SMTPAuth = true;
        $mail->Port = $_ENV['CORREO_PUERTO'];
        $mail->Username = $_ENV['CORREO_USUARIO'];
        $mail->Password = $_ENV['CORREO_PASSWORD'];

        $mail->setFrom("juansanmartin180499@gmail.com", "UpTask");
        $mail->addAddress($this->correo, "uptask.com");
        $mail->Subject = "Recupera tu cuenta";
        
        $mail->isHTML(TRUE);
        $mail->CharSet = "UTF-8";
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;

        $contenido = "<html>";
        $contenido .= "<p>Hola <strong>" . $this->nombre . "</strong>, Has solicitado un cambio de contraseña de tu cuenta en UpTask, confirma el cambio haciendo click en el siguiente enlace.</p>";
        $contenido .= "<p>Presiona aquí: <a href='" . $_ENV["APP_URL"] . "/cuenta/recuperar/password?token=" . $this->token . "'>Cambiar contraseña</a></p>";
        $contenido .= "<p>Si tú no solicitaste este cambio, puedes ignorar este mensaje.</p>";
        $contenido .= "</html>";

        $mail->Body = $contenido;
        $mail->send();
    }
}
?>