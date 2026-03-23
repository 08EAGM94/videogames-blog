<?php require_once 'includes/conexion.php';?>
<?php require_once 'includes/redireccion.php';?>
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
    <div id="principal">
        <h1>Editar Entrada</h1>
        <p>
            Edita tu entrada "<?=$entradaActual["titulo"]?>".
        </p>
        <br/>
        <form action="guardar-entrada.php?editar=<?=$entradaActual["Id"]?>" method="POST">
            <label for="titulo">Titulo</label>
            <input type="text" name="titulo" value="<?=$entradaActual["titulo"]?>"/>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "titulo") : "";?>
            
            <label for="categoria">Categoria</label>
            <select name="categoria">
                <?php
                $cgostmt = conseguirCategorias($db);
                if($cgostmt):
                while($cgos = sqlsrv_fetch_array($cgostmt, SQLSRV_FETCH_ASSOC)):    
             ?>
                    <option value="<?=$cgos["Id"]?>"
                   <?=($cgos["Id"] == $entradaActual["Categoria_id"]) ? 
                        'selected="selected"' : '';?> ><?=$cgos["Nombre"]?></option>
                <?php
                endwhile;
                endif;
             ?>   
            </select>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "categoria") : "";?>
            
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" style="max-width: 100%; width: 100%"><?=$entradaActual["Descripcion"]?></textarea>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "descripcion") : "";?>
            
            <input type="submit" value="Guardar"/>
        </form>
        <?php vaciarSesiones(); ?>
    </div>
<?php require_once 'includes/pie.php';?>

