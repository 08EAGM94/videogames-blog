<?php require_once 'includes/conexion.php';?>
<?php require_once 'includes/helpers.php';?> 
<?php
   if($_GET["id"] <= 0){
       header("Location: index.php");
       exit;
   }
   $entradaActual = conseguirEntrada($db, $_GET["id"]);
   
   if(!isset($entradaActual)){
       header("Location: index.php");
       exit;
   }
?>
<?php require_once 'includes/cabecera.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <!-- CAJA PRINCIPAL -->
    <div id="principal">
        
        <h1><?=$entradaActual["titulo"];?></h1>
        <a href="categoria.php?id=<?=$entradaActual["Categoria_id"]?>">
            <h2><?=$entradaActual["Categoria"];?></h2>
        </a>
        <h4><?=$entradaActual["Fecha"]->format('Y-m-d');?> | 
        <?=$entradaActual["Usuario"]?></h4>
        <p>
           <?=$entradaActual["Descripcion"];?> 
        </p>
        
        <?php if(isset($_SESSION["usuario"]) && $_SESSION["usuario"]["Id"] == 
                $entradaActual["Usuario_id"]):?>
            <a class="boton boton-verde" href="editar-entrada.php?id=<?=$entradaActual["Id"]?>">Editar entrada</a>
            <a class="boton boton-rojo" href="borrar-entrada.php?id=<?=$entradaActual["Id"]?>">Eliminar entrada</a>
        <?php endif; ?>
        
    </div>
<?php require_once 'includes/pie.php';?>

