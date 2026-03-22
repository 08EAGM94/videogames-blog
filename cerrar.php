<?php
    if(!isset($_SESSION)){
        session_start();
    }
    
    
    if(isset($_SESSION["usuario"])){
        //$_SESSION["usuario"] = null;
        session_destroy();
    }
    
    header("Location: index.php");
?>
