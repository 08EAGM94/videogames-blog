<?php
    //conexión
    $serverName = getenv("DB_SERVER").", ".getenv("PORT");
    $connectionInfo = array(
        "Database" => getenv("DATABASE"),
        "UID" => getenv("UID"),
        "PWD" => getenv("PWD"),
        "CharacterSet" => "UTF-8",
        "Encrypt" => true,         
        "TrustServerCertificate" => true
    );
   
    $db = sqlsrv_connect($serverName, $connectionInfo);
    
    //iniciar la sección
    if(!isset($_SESSION)){
        session_start();
    }
    
?>

