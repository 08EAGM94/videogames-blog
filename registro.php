<?php
if(isset($_POST)){
    require_once 'includes/conexion.php';
    if(!isset($_SESSION)){
        session_start();
    }
   
    //Recoger los valores del formulario de registro
    $nombre = (isset($_POST["nombre"])) ? $_POST["nombre"] : false;
    $apellidos = (isset($_POST["apellidos"])) ? $_POST["apellidos"] : false;
    $email = (isset($_POST["email"])) ? trim($_POST["email"]) : false;
    $pwd = (isset($_POST["password"])) ? $_POST["password"] : false;         
    //var_dump($_POST);
    //'/[0-9*)(="\'\$%^@+-]+/'
    $errores = array();
    //Validar los datos antes de guardarlos en la base de datos
    if(empty($nombre) || preg_match('/[0-9]+/', $nombre) ||
            preg_match('/[!@#$%^&*(),.?":{}|<>]+/', $nombre)){
        $errores["nombre"] = "El nombre no es valido"; 
    }
    
    if(empty($apellidos) || preg_match('/[0-9]+/',$apellidos) ||
            preg_match('/[!@#$%^&*(),.?":{}|<>]+/', $apellidos)){
        $errores["apellidos"] = "Los apellidos no son validos"; 
    }
    
    if(empty($email) || filter_var($email, FILTER_VALIDATE_EMAIL,
            ['flags' => FILTER_NULL_ON_FAILURE]) == null){
        $errores["email"] = "El correo no es valido"; 
    }
    
    if(empty($pwd) || strlen($pwd) <= 5){
        $errores["pwd"] = "La contraseña no es valida"; 
    }
    
    if(sizeof($errores) == 0){
        
        //Cifrar la contraseña
        $pwd_segura = password_hash($pwd, PASSWORD_BCRYPT, 
                ["cost" => 4]);
        
        //INSERTAR USUARIO EN LA BASE DE DATOS
        $sql = "INSERT INTO Usuarios VALUES('$nombre', '$apellidos', '$email', '$pwd_segura', GETDATE());";
        $guardar = sqlsrv_query($db, $sql);
        
        if($guardar){
            $_SESSION["completado"] = "El registro se ha completado con exito";
        }else{
            $_SESSION["errores"]["general"] = "Correo anteriormente registrado";
        }
    }else{
        $_SESSION["errores"] = $errores;
        
    }
    header("Location: index.php");
}
    
?>

