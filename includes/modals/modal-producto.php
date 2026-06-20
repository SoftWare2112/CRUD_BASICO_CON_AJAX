
    <!-- MODAL DE REGISTRO -->
    <div class="modal fade" id="modalRegistro" tabindex="-1" aria-labelledby="modalRegistroLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalRegistroLabel">
                        <i class="bi bi-box-seam me-2"></i>Registrar Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div id="mensajeRespuesta"></div>
                    <form id="insertarDatos">
                        <div class="mb-3">
                            <label for="claveProducto" class="form-label">Clave Producto</label>
                            <input type="text" class="form-control" id="claveProducto" name="claveproducto" placeholder="Ej: PROD001" required>
                        </div>
                        <div class="mb-3">
                            <label for="nombreProducto" class="form-label">Nombre Producto</label>
                            <input type="text" class="form-control" id="nombreProducto" name="nombreProducto" placeholder="Ej: Arroz" required>
                        </div>
                        <div class="mb-3">
                            <label for="precioProducto" class="form-label">Precio Producto</label>
                            <input type="number" step="0.01" class="form-control" id="precioProducto" name="precioProducto" placeholder="Ej: 25.50" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="descripcion" name="descripcion" rows="3" placeholder="Describe el producto..."></textarea>
                        </div>
                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-floppy me-1"></i> Guardar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!--Final del modal de insertar-->

    <!-- MODAL ACTUALIZAR -->
    <div class="modal fade" id="modalActualizar" tabindex="-1" aria-labelledby="modalActualizarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalActualizarLabel">
                        <i class="bi bi-pencil-square me-2"></i>Actualizar Producto
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="mensajeActualizar"></div>
                    <form id="actualizarDatos">
                        <!-- ✅ IDs únicos con prefijo "edit" -->
                        <input type="hidden" id="actualizarClave" name="claveproducto">
                        <div class="mb-3">
                            <label for="actualizarNomb" class="form-label">Nombre Producto</label>
                            <input type="text" class="form-control" id="actualizarNombre" name="nombreProducto" required>
                        </div>
                        <div class="mb-3">
                            <label for="actualizarPrecio" class="form-label">Precio Producto</label>
                            <input type="number" step="0.01" class="form-control" id="actualizarPrecio" name="precioProducto" required>
                        </div>
                        <div class="mb-3">
                            <label for="descripcion" class="form-label">Descripción</label>
                            <textarea class="form-control" id="actualizarDescripcion" name="descripcion" rows="3"></textarea>
                        </div>
                        <div class="modal-footer px-0 pb-0">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-warning">
                                <i class="bi bi-floppy me-1"></i> Actualizar
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div> <!--Final del modal de actualizar-->

    <!-- MODAL ELIMINAR -->
    <div class="modal fade" id="modalEliminar" tabindex="-1" aria-labelledby="modalEliminarLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">

                <div class="modal-header bg-danger text-white">
                    <h5 class="modal-title" id="modalEliminarLabel">
                        <i class="bi bi-trash3 me-2"></i>Eliminar Producto
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div id="mensajeEliminar"></div>
                    
                    <!-- 👈 Este input faltaba -->
                    <input type="hidden" id="eliminarClave">

                    <p>¿Estás seguro que deseas eliminar el producto:</p>
                    <p class="fw-bold" id="nombreEliminar"></p>
                    <p class="text-muted">Esta acción no se puede deshacer.</p>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-danger" id="btnConfirmarEliminar">
                        <i class="bi bi-trash3 me-1"></i> Sí, eliminar
                    </button>
                </div>

            </div>
        </div>
    </div> <!--Final modal ELIMINAR-->