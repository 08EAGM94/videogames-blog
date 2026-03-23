<?php require_once 'includes/cabecera.php';?>
    <?php require_once 'includes/redireccion.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <div id="principal">
        <h1>Crear Entradas</h1>
        <p>
            Añade nuevas Entradas al blog para que los usuarios puedan leerlas
            y disfrutar de nuestro contenido.
        </p>
        <br/>
        <form action="guardar-entrada.php" method="POST">
            <label for="titulo">Titulo</label>
            <input type="text" name="titulo"/>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "titulo") : "";?>
            
            <label for="categoria">Categoria</label>
            <select name="categoria">
                <?php
                $cgostmt = conseguirCategorias($db);
                if($cgostmt):
                while($cgos = sqlsrv_fetch_array($cgostmt, SQLSRV_FETCH_ASSOC)):    
             ?>
                    <option value="<?=$cgos["Id"]?>"><?=$cgos["Nombre"]?></option>
                <?php
                endwhile;
                endif;
             ?>   
            </select>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "categoria") : "";?>
            
            <label for="descripcion">Descripción</label>
            <textarea name="descripcion" style="max-width: 100%; width: 100%"></textarea>
            <?=(isset($_SESSION["errores-entradas"])) ? mostrarError($_SESSION["errores-entradas"], "descripcion") : "";?>
            
            <input type="submit" value="Guardar"/>
        </form>
        <?php vaciarSesiones(); ?>
    </div>    
<?php require_once 'includes/pie.php';?>

