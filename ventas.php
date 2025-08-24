<?php // Archivo: ventas.php ?>
<?php include 'menu.php'; ?>

<!-- Vista Historial de Ventas (Inicial) -->
<div id="ventas-historial-view"></div>
<!-- Vista Formulario Nueva Venta (Oculta) -->
<div id="ventas-formulario-view" style="display: none;">
    <div class="card p-4">
        <h2 class="h4 mb-4">Crear Nueva Factura de Venta</h2>
        <form id="invoice-form">
            <div class="row g-3 mb-4">
                <div class="col-md-6"><label for="invoice-customer" class="form-label">Cliente</label><select id="invoice-customer" class="form-select" required></select></div>
                <div class="col-md-6"><label for="invoice-date" class="form-label">Fecha</label><input type="date" id="invoice-date" class="form-control" required></div>
            </div>
            <div class="border-top pt-4 mb-4">
                <h3 class="h5 mb-3">Añadir Productos</h3>
                <div class="row g-3 align-items-end">
                    <div class="col-md-6"><label for="invoice-product" class="form-label">Producto</label><select id="invoice-product" class="form-select"></select></div>
                    <div class="col-md-3"><label for="invoice-quantity" class="form-label">Cantidad</label><input type="number" id="invoice-quantity" min="1" value="1" class="form-control"></div>
                    <div class="col-md-3"><button type="button" id="add-product-to-invoice" class="btn btn-primary w-100"><i class="bi bi-plus-circle me-1"></i> Añadir</button></div>
                </div>
            </div>
            <div class="table-responsive"><table class="table table-striped table-hover"><thead class="table-light"><tr><th>Producto</th><th>Cantidad</th><th>Precio Unit.</th><th>Total</th><th>Acción</th></tr></thead><tbody id="invoice-items-body"></tbody></table></div>
            <div class="d-flex justify-content-end mt-4"><div class="col-md-5 col-lg-4"><div class="d-flex justify-content-between"><span>Subtotal:</span> <span id="invoice-subtotal" class="fw-bold">$0.00</span></div><div class="d-flex justify-content-between"><span>ITBIS (18%):</span> <span id="invoice-tax" class="fw-bold">$0.00</span></div><hr><div class="d-flex justify-content-between h5"><span>Total:</span> <span id="invoice-total" class="fw-bold text-primary">$0.00</span></div></div></div>
            <div class="d-flex justify-content-end gap-2 border-top pt-4 mt-4"><button type="button" class="btn btn-secondary" id="btn-volver-historial-ventas">Volver al Historial</button><button type="submit" class="btn btn-success"><i class="bi bi-check-circle me-1"></i> Generar Factura</button></div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>