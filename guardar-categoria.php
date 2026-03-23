<?php
    if(isset($_POST)){
        require_once 'includes/conexion.php';
        $nombre = (isset($_POST["nombre"])) ? $_POST["nombre"] : false;
        $errores = array();
        //Validar los datos antes de guardarlos en la base de datos
        if(empty($nombre) || preg_match('/[0-9]+/', $nombre) ||
                preg_match('/[!@#$%^&*(),.?":{}|<>]+/', $nombre)){
            $errores["nombre"] = "La categoría no es válida"; 
        }

        $_SESSION["errores"] = $errores;
        
        if(sizeof($errores) == 0){
            $sql = "INSERT INTO Categorias VALUES('$nombre');";
            $guardar = sqlsrv_query($db, $sql);
        }
    }
    header("Location: crear-categoria.php");
    exit; 
?>

