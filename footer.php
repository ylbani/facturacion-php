<?php // Archivo: footer.php (CORREGIDO Y REORGANIZADO) ?>
            </main>
        </div>
    </div>

    <!-- Modals -->
    <div class="modal fade" id="data-modal" tabindex="-1"><div class="modal-dialog modal-lg"><div class="modal-content"><div class="modal-header"><h5 class="modal-title" id="modal-title"></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><form id="data-form" class="row g-3" enctype="multipart/form-data"></form></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary" form="data-form">Guardar</button></div></div></div></div>
    <div class="modal fade" id="import-modal" tabindex="-1"><div class="modal-dialog modal-xl"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Importar Productos desde Excel</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><div class="mb-3"><label for="excel-file-input" class="form-label">Seleccionar archivo Excel (.xlsx, .xls)</label><input class="form-control" type="file" id="excel-file-input" accept=".xlsx, .xls"></div><p class="text-muted small">Asegúrese de que el archivo Excel tenga las columnas: <strong>name, categoria_id, price, stock</strong>.</p><hr><h6 class="mb-3">Vista Previa de Datos a Importar:</h6><div id="import-preview-container" class="table-responsive"><table class="table table-sm table-bordered"><thead class="table-light" id="import-preview-header"></thead><tbody id="import-preview-body"></tbody></table><p id="import-no-data" class="text-center text-muted">Aún no se ha seleccionado ningún archivo.</p></div><div id="import-progress" class="mt-3" style="display: none;"><div class="progress"><div id="import-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div></div><p id="import-progress-text" class="text-center mt-1"></p></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn btn-success" id="confirm-import-btn" disabled>Confirmar Importación</button></div></div></div></div>
    <div class="toast-container position-fixed top-0 end-0 p-3"><div id="appToast" class="toast" role="alert" aria-live="assertive" aria-atomic="true"><div class="toast-header"><strong class="me-auto" id="toast-title">Notificación</strong><button type="button" class="btn-close" data-bs-dismiss="toast"></button></div><div class="toast-body" id="toast-message"></div></div></div>
    <div class="modal fade" id="imei-entry-modal" tabindex="-1"><div class="modal-dialog modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Ingresar IMEIs</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p>Por favor, ingrese un IMEI para cada unidad del producto.</p><form id="imei-entry-form"></form></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn btn-primary" id="confirm-imei-entry">Añadir Producto</button></div></div></div></div>
    <div class="modal fade" id="imei-selection-modal" tabindex="-1"><div class="modal-dialog modal-dialog-scrollable"><div class="modal-content"><div class="modal-header"><h5 class="modal-title">Seleccionar IMEIs a Vender</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div><div class="modal-body"><p>Seleccione los IMEIs que desea vender. La cantidad se ajustará automáticamente.</p><div id="imei-selection-container"></div></div><div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button><button type="button" class="btn btn-primary" id="confirm-imei-selection">Añadir a la Venta</button></div></div></div></div>

    <!-- Librerías JS -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Scripts Modulares -->
    <script>
        // Definir la página actual para que los scripts la puedan usar
        const currentPage = '<?php echo basename($_SERVER['PHP_SELF']); ?>';
    </script>
    <script src="js/main.js"></script>
    <script src="js/dashboard.js"></script>
    <script src="js/ventas.js"></script>
    <script src="js/compras.js"></script>
    <script src="js/productos.js"></script>
    <script src="js/clientes.js"></script>
    <script src="js/suplidores.js"></script>
    <script src="js/configuracion.js"></script>
    <script src="js/reportes.js"></script>
    <script src="js/pos.js"></script> <!-- NUEVO SCRIPT -->
</body>
</html>
