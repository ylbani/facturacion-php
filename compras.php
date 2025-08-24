<?php // Archivo: compras.php ?>
<?php include 'menu.php'; ?>

<!-- Vista Historial de Compras (Inicial) -->
<div id="compras-historial-view"></div>
<!-- Vista Formulario Nueva Compra (Oculta) -->
<div id="compras-formulario-view" style="display: none;">
    <div class="card p-4 mb-4">
        <h2 class="h4 mb-4">Registrar Nueva Compra a Suplidor</h2>
        <form id="purchase-form">
            <div class="row g-3 mb-4">
                <div class="col-md-4"><label for="purchase-supplier" class="form-label">Suplidor</label><select id="purchase-supplier" class="form-select" required></select></div>
                <div class="col-md-4"><label for="purchase-ref" class="form-label">Nº Factura Suplidor</label><input type="text" id="purchase-ref" class="form-control"></div>
                <div class="col-md-4"><label for="purchase-date" class="form-label">Fecha de Compra</label><input type="date" id="purchase-date" class="form-control" required></div>
            </div>
            <div class="border-top pt-4 mb-4">
                <h3 class="h5 mb-3">Añadir Productos Comprados</h3>
                <div class="row g-3 align-items-end">
                    <div class="col-md-5"><label for="purchase-product" class="form-label">Producto</label><select id="purchase-product" class="form-select"></select></div>
                    <div class="col-md-2"><label for="purchase-quantity" class="form-label">Cantidad</label><input type="number" id="purchase-quantity" min="1" value="1" class="form-control"></div>
                    <div class="col-md-3"><label for="purchase-cost" class="form-label">Costo Unitario</label><div class="input-group"><span class="input-group-text">$</span><input type="number" id="purchase-cost" min="0" step="0.01" class="form-control" required></div></div>
                    <div class="col-md-2"><button type="button" id="add-product-to-purchase" class="btn btn-primary w-100"><i class="bi bi-plus-circle"></i></button></div>
                </div>
            </div>
            <div class="table-responsive"><table class="table table-striped"><thead class="table-light"><tr><th>Producto</th><th>Cantidad</th><th>Costo Unit.</th><th>Subtotal</th><th>Acción</th></tr></thead><tbody id="purchase-items-body"></tbody></table></div>
            <div class="d-flex justify-content-end mt-4"><div class="col-md-5 col-lg-4"><div class="d-flex justify-content-between h5"><span>Total de la Compra:</span> <span id="purchase-total" class="fw-bold text-danger">$0.00</span></div></div></div>
            <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4"><button type="button" class="btn btn-secondary" id="btn-volver-historial-compras">Volver al Historial</button><button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Registrar Compra</button></div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>