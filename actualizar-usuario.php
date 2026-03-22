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
    
    if(sizeof($errores) == 0){
        
        //COMPROBAR SI EL EMAIL YA EXISTE
        $sql= "SELECT Id, Email FROM Usuarios WHERE Email = '$email'";
        $isset_email = sqlsrv_query($db, $sql);
        $isset_user = sqlsrv_fetch_array($isset_email, SQLSRV_FETCH_ASSOC);
        
        if(!isset($isset_user)){
            //ACTUALIZAR USUARIO EN LA BASE DE DATOS
            $uid = $_SESSION["usuario"]["Id"];

            $sql = "UPDATE Usuarios SET Nombre = '$nombre', Apellidos = '$apellidos', Email = '$email' WHERE Id = $uid;";
            $guardar = sqlsrv_query($db, $sql);

            if($guardar){
                $_SESSION["usuario"]["Nombre"] = $nombre;
                $_SESSION["usuario"]["Apellidos"] = $apellidos;
                $_SESSION["usuario"]["Email"] = $email;
                $_SESSION["completado"] = "Tus datos se han actualizado con exito";
            }else{
                $_SESSION["errores"]["general"] = "Fallo al actualizar tus datos";
            }
        }else{
            $_SESSION["errores"]["general"] = "El correo ya existe en la base de datos";
        }
    }else{
        $_SESSION["errores"] = $errores;
        
    }
    
}
    header("Location: mis-datos.php");
?>

