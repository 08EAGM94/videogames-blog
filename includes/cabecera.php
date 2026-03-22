<?php require_once 'conexion.php';?>
<?php require_once 'helpers.php';?>
<!DOCTYPE HTML>
<html lang="es">
    <head>
        <meta charset="utf-8"/>
        <title>Blog de Videojuegos</title>
        <link rel="stylesheet" type="text/css" href="./assets/css/style.css"/>
    </head>
    
    <body>
        <!-- CABECERA -->
        <header id="cabecera">
            <div id="logo">
                <a href="index.php">
                    Blog de Videojuegos
                </a>
            </div>
            
            <!-- MENÚ -->
            <nav id="menu">
                <ul>
                    <li>
                        <a href="index.php">Inicio</a>
                    </li> 
                    <?php
                    $stmt = conseguirCategorias($db);
                    if($stmt):
                    while($catego = sqlsrv_fetch_array($stmt,SQLSRV_FETCH_ASSOC)): 
                    ?>
                        <li>
                            <a href="categoria.php?id=<?= $catego["Id"] ?>">
                                <?= $catego["Nombre"] ?>
                            </a>
                        </li>
                    <?php 
                    endwhile;
                    endif;
                ?>
                       
                    </li> 
                    <li>
                        <a href="index.php">Sobre mí</a>
                    </li> 
                    <li>
                        <a href="index.php">Contacto</a>
                    </li> 
                </ul>
            </nav>
        </header>
        
        <div id="contenedor">

