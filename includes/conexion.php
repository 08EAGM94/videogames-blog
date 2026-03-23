<?php
    
    //conexión
    $serverName = getenv("SQL_SERVER").", ".getenv("SQL_PORT");
    $connectionInfo = array(
        "Database" => getenv("SQL_DATABASE"),
        "UID" => getenv("SQL_UID"),
        "PWD" => getenv("SQL_PWD"),
        "CharacterSet" => "UTF-8",
        "Encrypt" => true,         
        "TrustServerCertificate" => true
    );
   
    $db = sqlsrv_connect($serverName, $connectionInfo);
    
    //iniciar la sección
    if(empty($_SESSION)){
        session_start();
    }

    ob_start();