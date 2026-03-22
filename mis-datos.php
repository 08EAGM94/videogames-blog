<?php require_once 'includes/redireccion.php';?>
<?php require_once 'includes/cabecera.php';?>     
    <?php require_once 'includes/lateral.php'; ?>
    <div id="principal">
        <h1>Mis datos</h1>
        <p>
            Puedes actualizar tus datos aqui.
        </p>
        <br/>
        <?php if (isset($_SESSION["completado"])): ?>
            <div class="alerta alerta-exito"><?= $_SESSION["completado"] ?></div>
        <?php else: ?>
            <?=
            (isset($_SESSION["errores"]["general"])) ?
                    "<div class='alerta alerta-error'>"
                    . $_SESSION["errores"]["general"] . "</div>" : "";
            ?>
        <?php endif; ?>    
        <form action="actualizar-usuario.php" method="POST">

            <label for="nombre">Nombre</label>
            <input type="text" name="nombre" value="<?=$_SESSION["usuario"]["Nombre"];?>"/>
            <?php echo (isset($_SESSION["errores"])) ? mostrarError($_SESSION["errores"], "nombre") : ""; ?>

            <label for="apellidos">Apellidos</label>
            <input type="text" name="apellidos" value="<?=$_SESSION["usuario"]["Apellidos"];?>"/>
            <?php echo (isset($_SESSION["errores"])) ? mostrarError($_SESSION["errores"], "apellidos") : ""; ?>
            
            <label for="email">Email</label>
            <input type="email" name="email" value="<?=$_SESSION["usuario"]["Email"];?>"/>
            <?php echo (isset($_SESSION["errores"])) ? mostrarError($_SESSION["errores"], "email") : "";?>

            <input type="submit" name="submit" value="Actualizar"/>

        </form>

        <?php vaciarSesiones(); ?>
    </div>    
<?php require_once 'includes/pie.php';?>

