<?php
function obtenerProductos($conexion) {
    $sql       = "SELECT claveproducto, nombreProducto, precioProducto, descripcion 
                  FROM productos 
                  ORDER BY nombreProducto ASC";
    $resultado = mysqli_query($conexion, $sql);
    $productos = [];

    if ($resultado) {
        while ($fila = mysqli_fetch_assoc($resultado)) {
            $productos[] = $fila;
        }
        mysqli_free_result($resultado);
    }

    return $productos;
}