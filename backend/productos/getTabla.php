<?php
require_once __DIR__ . '/../../includes/database/conexion.php';
require_once __DIR__ . '/select.php';




$productos = obtenerProductos($conexion);

    if(count($productos) > 0): ?>
        <table class="table table-dark table-striped">
            <thead>
                <tr>
                    <th scope="col">Clave producto</th>
                    <th scope="col">Nombre Producto</th>
                    <th scope="col">Costo Producto</th>
                    <th scope="col">Descripcion</th>
                    <th scope="col">Actualizar</th>
                    <th scope="col">Eliminar</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($productos as $producto): ?>
                <tr>
                    <td><?php echo htmlspecialchars($producto['claveproducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['nombreProducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['precioProducto']); ?></td>
                    <td><?php echo htmlspecialchars($producto['descripcion']); ?></td>
                    <td>
                        <button class="btn btn-sm btn-warning btnActualizar"
                            data-clave="<?php echo htmlspecialchars($producto['claveproducto']); ?>"
                            data-nombre="<?php echo htmlspecialchars($producto['nombreProducto']); ?>"
                            data-precio="<?php echo htmlspecialchars($producto['precioProducto']); ?>"
                            data-descripcion="<?php echo htmlspecialchars($producto['descripcion']); ?>">
                            <i class="bi bi-pencil-square"></i>
                        </button>
                    </td>
                    <td>
                    <button class="btn btn-sm btn-danger btnEliminar"
                        data-clave="<?php echo htmlspecialchars($producto['claveproducto']); ?>"
                        data-nombre="<?php echo htmlspecialchars($producto['nombreProducto']); ?>">
                        <i class="bi bi-trash3"></i>
                    </button>
                </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php else: ?>
            <div class="alert alert-info">No hay informacion de los productos</div>
        <?php endif; ?>

