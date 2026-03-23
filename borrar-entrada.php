<?php
    require_once 'includes/conexion.php';
    
    if(isset($_SESSION["usuario"]) && isset($_GET["id"])){
        $entrada_id = $_GET["id"];
        $usuario_id = $_SESSION["usuario"]["Id"];
        $sql = "DELETE FROM Entradas WHERE Usuario_id = {$usuario_id} "
        ."AND Id = {$entrada_id}";
        sqlsrv_query($db, $sql);
    }
    header("Location: index.php");
    exit;
?>

