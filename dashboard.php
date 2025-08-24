<?php // Archivo: dashboard.php ?>
<?php include 'menu.php'; ?>

<div id="dashboard-content">
    <h2 class="h4 mb-4">Dashboard</h2>
    <div class="row">
        <!-- KPI Cards -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <i class="bi bi-cash-coin kpi-icon text-primary"></i>
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas (Este Mes)</div>
                        <div id="kpi-sales" class="h5 mb-0 font-weight-bold text-gray-800">$0.00</div>
                    </div>
                </div>
            </div>
        </div>
         <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <i class="bi bi-receipt kpi-icon text-success"></i>
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Facturas (Este Mes)</div>
                        <div id="kpi-invoices" class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                    </div>
                </div>
            </div>
        </div>
         <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-info shadow h-100 py-2">
                <div class="card-body">
                    <i class="bi bi-truck kpi-icon text-info"></i>
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Compras (Este Mes)</div>
                        <div id="kpi-purchases" class="h5 mb-0 font-weight-bold text-gray-800">$0.00</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card kpi-card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <i class="bi bi-people-fill kpi-icon text-warning"></i>
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Total Clientes</div>
                        <div id="kpi-customers" class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row mt-4">
        <!-- Top Selling Products -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Productos Más Vendidos</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Producto</th><th>Cantidad Vendida</th></tr></thead>
                            <tbody id="top-products-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <!-- Low Stock Products -->
        <div class="col-lg-6 mb-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-danger">Productos con Bajo Stock</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm">
                            <thead><tr><th>Producto</th><th>Stock Actual</th></tr></thead>
                            <tbody id="low-stock-table"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>