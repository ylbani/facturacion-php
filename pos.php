<?php // Archivo: pos.php (ACTUALIZADO) ?>
<?php include 'menu.php'; ?>

<div class="pos-container">
    <!-- Columna de Categorías -->
    <div class="pos-sidebar">
        <div class="p-3">
            <h5>Categorías</h5>
        </div>
        <ul class="nav flex-column" id="pos-categories">
            <!-- Las categorías se cargarán aquí -->
            <li class="nav-item p-3 text-center"><div class="spinner-border spinner-border-sm"></div></li>
        </ul>
        <!-- NUEVO: Botón para salir del POS -->
        <div class="mt-auto p-3 border-top">
            <a href="dashboard.php" class="btn btn-outline-secondary w-100"><i class="bi bi-arrow-left-circle me-1"></i> Salir del POS</a>
        </div>
    </div>

    <!-- Contenido Principal (Productos) -->
    <div class="pos-main">
        <div class="pos-header">
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="product-search" class="form-control" placeholder="Buscar productos por nombre...">
            </div>
        </div>
        <div class="pos-grid row" id="product-grid">
            <!-- Los productos se cargarán aquí -->
        </div>
    </div>

    <!-- Carrito de Compras -->
    <div class="pos-cart">
        <div class="cart-header">
            <h5>Orden Actual</h5>
            <button class="btn btn-sm btn-outline-danger" id="clear-cart-btn">Limpiar</button>
        </div>
        <div class="cart-items" id="cart-items-list">
            <p class="text-center text-muted mt-4">El carrito está vacío</p>
        </div>
        <div class="cart-summary">
            <div class="summary-item">
                <span>Subtotal</span>
                <span id="cart-subtotal">$0.00</span>
            </div>
            <div class="summary-item">
                <span>ITBIS (18%)</span>
                <span id="cart-tax">$0.00</span>
            </div>
            <div class="form-check form-switch my-2 ms-1">
                <input class="form-check-input" type="checkbox" role="switch" id="itbis-toggle" checked>
                <label class="form-check-label" for="itbis-toggle">Cobrar ITBIS</label>
            </div>
            <hr>
            <div class="summary-item total">
                <span>Total</span>
                <span id="cart-total">$0.00</span>
            </div>
            <button class="btn btn-primary w-100 mt-3" id="process-sale-btn" disabled>Realizar Venta</button>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>
