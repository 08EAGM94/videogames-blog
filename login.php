<?php
    //Recoger datos del formulario
    if(isset($_POST)){
        
        //iniciar la sesión y la conexión a la BD
        require_once 'includes/conexion.php';
        
        if(isset($_SESSION["error_login"])){
                $_SESSION["error_login"] = null;
        }
        
        $email = (isset($_POST["email"])) ? trim($_POST["email"]) : false;
        $pwd = (isset($_POST["password"])) ? $_POST["password"] : false;
        
        //Consulta para comprobar las crendenciales del usuario
        $sql = "SELECT * FROM Usuarios WHERE Email = '$email'";
        $login = sqlsrv_query($db, $sql);
     
        if($login && !sqlsrv_num_rows($login)){
            //Comprobar la contraseña
            $usuario = sqlsrv_fetch_array($login, SQLSRV_FETCH_ASSOC);
            
            $verificar = password_verify($pwd, $usuario["Password"]);
            
            
            
            if($verificar){
                //Utilizar una sesión para enviar los datos del usuario logueado
                $_SESSION["usuario"] = $usuario;
            }else{
                //si algo falla, enviar una sesión con el fallo
                $_SESSION["error_login"] = "No se encontró al usuario";
            }
        }else{
            $_SESSION["error_login"] = "No se encontró al usuario";
        }
        //redirigir al index
        header("Location: index.php");
        exit;
    }
    
    
?>

