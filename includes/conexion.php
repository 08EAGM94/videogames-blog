<?php
    //conexión
    $serverName = "DESKTOP-PME76AI\\SQLEXPRESS, 1433";
    $connectionInfo = array(
        "Database" => "Phpandsql",
        "UID" => "sa",
        "PWD" => "1234",
        "CharacterSet" => "UTF-8"
    );
   
    $db = sqlsrv_connect($serverName, $connectionInfo);
    
    //iniciar la sección
    if(!isset($_SESSION)){
        session_start();
    }
    
?>

