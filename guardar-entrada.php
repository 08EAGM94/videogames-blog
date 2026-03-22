<?php
    if(isset($_POST)){
        require_once 'includes/conexion.php';
        $titulo = (isset($_POST["titulo"])) ? $_POST["titulo"] : false;
        $categoria = (isset($_POST["categoria"])) ? (int)$_POST["categoria"] : false;
        $descripcion = (isset($_POST["descripcion"])) ? $_POST["descripcion"] : false;
        $usuario = $_SESSION["usuario"]["Id"];
        
        $errores = array();
        //Validar los datos antes de guardarlos en la base de datos
        if(empty($titulo)){
            $errores["titulo"] = "El titulo no es valido"; 
        }
        
        if(empty($categoria) || !is_int($categoria)){
            $errores["categoria"] = "La categoria no es valida"; 
        }
        
        if(empty($descripcion)){
            $errores["descripcion"] = "La descripción no es valida"; 
        }
        
        if(sizeof($errores) == 0){
            if(isset($_GET["editar"])){
                $entrada_id = $_GET["editar"];
                $usuario_id = $_SESSION["usuario"]["Id"];
                $sql = "UPDATE Entradas SET titulo = '$titulo', "
                        ."Descripcion ='$descripcion', Categoria_id = "
                        ."{$categoria} WHERE Id = {$entrada_id} AND "
                        ."Usuario_id = {$usuario_id}";        
            }else{
                $sql = "INSERT INTO Entradas VALUES($usuario, $categoria, '$titulo','$descripcion', GETDATE());";
            }
            
            $guardar = sqlsrv_query($db, $sql);
            header("Location: index.php");
        }else{
            $_SESSION["errores-entradas"] = $errores;
            if(isset($_GET["editar"])){
                header("Location: editar-entrada.php?id=".$_GET["editar"]);
            }else{
                header("Location: crear-entradas.php");
            }
            
        }
    }
    
?>

