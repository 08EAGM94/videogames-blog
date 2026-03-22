<?php require_once 'includes/cabecera.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <!-- CAJA PRINCIPAL -->
    <div id="principal">
        <h1>Ultimas entradas</h1>
        <?php
        $stmt = conseguirEntradas($db, 4);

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
 
        <div id="ver-todas">
            <a href="entradas.php">Ver todas las entradas</a>
        </div>
    </div>
<?php require_once 'includes/pie.php';?>        
        
