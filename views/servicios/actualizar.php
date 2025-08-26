<h1 class="nombre-pagina">Actualizar servicios</h1>

<?php
 include_once  __DIR__ .'/../templates/barra.php';
 include_once  __DIR__ .'/../templates/alertas.php';
?>

<form  method="post" class="formulario"><!-- no se pone action por que la url es diferente ya que llega el id por el metodo get -->

    <?php include_once  __DIR__."/formulario.php" ?>
    <input type="submit" class="boton" value="Guardar Servicio">
</form>