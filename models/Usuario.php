<?php
namespace Model;

class Usuario extends ActiveRecord {
  protected static $tabla = "usuarios";
  protected static $columnasDB = ["id", "nombre", "apellido", "correo", "password", "token", "confirmado"];

  public $id;
  public $nombre;
  public $apellido;
  public $correo;
  public $password;
  public $token;
  public $confirmado;

  public function __construct($arreglo = []){
  $this->id = $arreglo["id"] ?? null;
  $this->nombre = $arreglo["nombre"] ?? "";
  $this->apellido = $arreglo["apellido"] ?? "";
  $this->correo = $arreglo["correo"] ?? "";
  $this->password = $arreglo["password"] ?? "";
  $this->token = $arreglo["token"] ?? "";
  $this->confirmado = $arreglo["confirmado"] ?? 0;
  }

  public function validar_cuenta_nueva(){
    if(!$this->nombre){
      self::$alertas["error"][] = "El nombre es obligatorio";
    };

    if(!$this->apellido){
      self::$alertas["error"][] = "El apellido es obligatorio";
    };

    if(!$this->correo){
      self::$alertas["error"][] = "El correo electrónico es obligatorio";
    };

    $password_vacio = empty($this->password);
    $password2_vacio = empty($_POST["repetir_password"]);
    $password_igual = $this->password === $_POST["repetir_password"];

    if($password_vacio || $password2_vacio){
      self::$alertas["error"][] = "La contraseña y su confirmación son obligatorias";
    } else {
      if(strlen($this->password) < 8){
      self::$alertas["error"][] = "La contraseña debe tener al menos 8 caracteres";
      } else {
        if(!$password_igual){
          self::$alertas["error"][] = "La contraseña y su confirmación deben ser iguales";
        };
      };
    };
    return self::$alertas;
  }

  public function validar_password(){
    if(!$this->password){
      self::$alertas["error"][] = "La contraseña no puede ir vacía";
    } else {
      if(strlen($this->password) < 8){
      self::$alertas["error"][] = "La contraseña debe tener al menos 8 caracteres";
      };
    };
    return self::$alertas;
  }

  //Hashea la contraseña
  public function hashear_password(){
    $this->password = password_hash($this->password, PASSWORD_BCRYPT);
  }

  public function crear_token(){
    $this->token = uniqid();
  }

  public function validar_correo(){
    if(!$this->correo){
      self::$alertas["error"][] = "El Correo Electrónico es obligatorio";
    } else {
      if(!filter_var($this->correo, FILTER_VALIDATE_EMAIL)){
        self::$alertas["error"][] = "El Correo Electrónico no es válido";
      };
    };

    return self::$alertas;
  }

  public function validar_login(){
    if(!$this->correo){
      self::$alertas["error"][] = "El Correo Electrónico es obligatorio";
    } else {
      if(!filter_var($this->correo, FILTER_VALIDATE_EMAIL)){
        self::$alertas["error"][] = "El Correo Electrónico no es válido";
      };
    };

    if(!$this->password){
      self::$alertas["error"][] = "La contraseña es obligatoria";
    };
    return self::$alertas;
  }

  public function validar_perfil(){
    if(!$this->nombre){
      self::$alertas["error"][] = "El nombre es obligatorio";
    };

    if(!$this->apellido){
      self::$alertas["error"][] = "El apellido es obligatorio";
    };

    if(!$this->correo){
      self::$alertas["error"][] = "El correo electrónico es obligatorio";
    };
    return self::$alertas;
  }
}
?>