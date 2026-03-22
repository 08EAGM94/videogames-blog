
<?php
   if(!isset($_POST["busqueda"]) || empty(trim($_POST["busqueda"]))){
       header("Location: index.php");
   }   
?>
<?php require_once 'includes/cabecera.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <!-- CAJA PRINCIPAL -->
    <div id="principal">
        
        <h1>Busqueda: "<?=$_POST["busqueda"]?>"</h1>
        <?php
        $busqueda = conseguirEntradas($db, 0, 0, $_POST["busqueda"]);
        if ($busqueda):
            while ($entries = sqlsrv_fetch_array($busqueda, SQLSRV_FETCH_ASSOC)):?>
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

