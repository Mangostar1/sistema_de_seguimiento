<div class="modal fade" id="modalEliminar" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" action="./app/service/productoService.php?action=eliminar_producto" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title text-danger">🗑️ Confirmar Eliminación</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <input type="hidden" name="id" id="delete-id">

                <p>¿Estás seguro de eliminar el siguiente producto?</p>

                <ul class="list-group">
                    <li class="list-group-item"><strong>Nombre:</strong> <span id="delete-nombre"></span></li>
                    <li class="list-group-item"><strong>SKU:</strong> <span id="delete-sku"></span></li>
                </ul>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-danger">Eliminar</button>
            </div>
        </form>
    </div>
</div>
