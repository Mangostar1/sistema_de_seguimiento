<div class="modal fade" id="modalEditar" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="./app/service/productoService.php?action=editar_producto" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">✏️ Editar Producto</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="edit-id">

                <div class="mb-3">
                    <label class="form-label">Nombre</label>
                    <input type="text" name="nombre" id="edit-nombre" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">SKU</label>
                    <input type="text" name="sku" id="edit-sku" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Numero de Seguimiento</label>
                    <input type="text" name="seguimiento" id="edit-seguimiento" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Ubicación</label>
                    <input type="text" name="ubicacion" id="edit-ubicacion" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Cantidad</label>
                    <input type="text" name="cantidad" id="edit-cantidad" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="edit-estado" class="form-label">Estado del producto</label>
                    <select name="estado_id" id="edit-estado" class="form-select" required>
                        <option value="1">En almacén</option>
                        <option value="2">En tránsito</option>
                        <option value="3">Despachado</option>
                    </select>
                </div>


                <div class="mb-3">
                    <label class="form-label">Fecha de despacho</label>
                    <input type="datetime-local" name="fecha-despacho" id="edit-fecha-despacho" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Descripción</label>
                    <textarea name="descripcion" id="edit-descripcion" class="form-control" rows="3"></textarea>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-warning">Guardar Cambios</button>
            </div>
        </form>
    </div>
</div>