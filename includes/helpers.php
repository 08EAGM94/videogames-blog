<?php
    
    function mostrarError($errores, $campo){
        $alerta = "";
        if(isset($errores[$campo]) && !empty($campo)){
            $alerta = "<div class='alerta alerta-error'>"
                    .$errores[$campo]."</div>";
            
        }
        return $alerta;
    }
    
    function vaciarSesiones(){
        
        //$borrado = false;
        
        if(isset($_SESSION["errores"])){
            $_SESSION["errores"] = null;
            //$borrado = session_unset();
        }
        
        
        if(isset($_SESSION["completado"])){
            $_SESSION["completado"] = null;
            //$borrado = session_unset();
        }
        
        if(isset($_SESSION["errores-entradas"])){
            $_SESSION["errores-entradas"] = null;
            //$borrado = session_unset();
        }

        return true;
    }

    function conseguirCategorias($conexion, $id = 0){
        $sql = "";
        ($id > 0) ? $sql .= "SELECT * FROM Categorias WHERE Id = {$id};" : $sql .= "SELECT * FROM Categorias ORDER BY Id ASC;";
    
        $categorias = sqlsrv_query($conexion, $sql);
        if($categorias && $id == 0){
            return $categorias;
        }else if($categorias && $id > 0){
            return sqlsrv_fetch_array($categorias, SQLSRV_FETCH_ASSOC);
        }
        
        return false;
    }
    
    function conseguirEntrada($conexion, $id){
        $sql = "SELECT e.*, c.Nombre AS 'Categoria', CONCAT(u.Nombre, ' ', "
                ."u.Apellidos) AS 'Usuario' FROM Entradas e "
                ."INNER JOIN Categorias c ON e.Categoria_id  = c.Id "
                ."INNER JOIN Usuarios u ON e.Usuario_id  = u.Id "
                ."WHERE e.Id = {$id}";
        $entrada = sqlsrv_query($conexion, $sql);
        if($entrada){
            return sqlsrv_fetch_array($entrada, SQLSRV_FETCH_ASSOC);
        }
        return false;
    }
    
    function conseguirEntradas($conexion, $top = 0, $cgoid = 0, $busqueda = null){
        $sqlstr = "";
        ($top > 0) ? $sqlstr .= "SELECT TOP {$top}" : $sqlstr .= "SELECT";
        $sql = $sqlstr." e.*, c.Nombre AS 'Categoria' FROM Entradas e INNER JOIN Categorias c ON e.Categoria_id  = c.Id ";
        if($cgoid > 0){
            $sql .= "WHERE e.Categoria_id = {$cgoid} ";
        }
        if(isset($busqueda)){
            $sql .= "WHERE e.titulo LIKE '%$busqueda%' ";
        }
        $sql .= "ORDER BY e.Id DESC;";
        $entradas = sqlsrv_query($conexion, $sql);
        if($entradas){
            return $entradas;
        }
        
        return false;
    }
?>

