<?php
    require_once 'includes/database/conexion.php';
    require_once 'backend/productos/select.php';
    $productos = obtenerProductos($conexion);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trabajo con Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"> 
    <link rel="stylesheet" href="assets/css/styles.css">
</head>
<body>
<div class="container">

   <?php include 'includes/templates/headers.php'; ?>

    <!-- CONTENIDO PRINCIPAL -->
    <div class="article">

        <div class="boton">
            <button type="button" data-bs-toggle="modal" data-bs-target="#modalRegistro" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Registrar producto
            </button>
        </div>


        <!--Envolvemos la tabla dentro de un div-->
        <div id="tablaProductos">
            <?php if(count($productos) > 0): ?>
                <table class="table table-dark table-striped">
                     <?php include 'backend/productos/getTabla.php'; ?>
                </table>
            <?php else: ?>
                <div class="alert alert-info">No hay informacion de los productos</div>
            <?php endif; ?>
        </div>

    </div>
    <?php include 'includes/modals/modal-producto.php'; ?>
    <?php include 'includes/templates/footer.php'; ?>

</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<script src="assets/js/productos.js"></script>
</body>
</html>