<?php require_once 'includes/conexion.php';?>
<?php require_once 'includes/helpers.php';?> 
<?php
   if($_GET["id"] <= 0){
       header("Location: index.php");
       exit;
   }
   $uncgo = conseguirCategorias($db, $_GET["id"]);
   
   if(!isset($uncgo)){
       header("Location: index.php");
       exit;
   }
?>
<?php require_once 'includes/cabecera.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <!-- CAJA PRINCIPAL -->
    <div id="principal">
        
        <h1>Entradas con categoría "<?=$uncgo["Nombre"]?>"</h1>
        <?php
        $stmt = conseguirEntradas($db, 0, $_GET["id"]);
        if ($stmt):
            while ($entries = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)):?>
                <article class="entrada">
                    <a href="entrada.php?id=<?=$entries["Id"]?>">
                        <h2><?=$entries["titulo"]?></h2>
                        <span class="fecha"><?=$entries["Categoria"].
                " | ".$entries["Fecha"]->format('Y-m-d');?></span>
                        <p>
                            <?= substr($entries["Descripcion"], 0, 180). "..."?>
                        </p>
                    </a>                   
                </article>
        <?php 
            endwhile;
          endif;
      ?>
    </div>
<?php require_once 'includes/pie.php';?>

