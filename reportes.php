<?php // Archivo: reportes.php (ACTUALIZADO) ?>
<?php include 'menu.php'; ?>

<div class="container-fluid">
    <h2 class="h4 mb-4">Módulo de Reportes</h2>
    
    <div class="card shadow mb-4">
        <div class="card-header">
            Filtros del Reporte
        </div>
        <div class="card-body">
            <form id="report-form" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="report-type" class="form-label">Tipo de Reporte</label>
                    <select id="report-type" class="form-select">
                        <option value="ventas_rango">Ventas por Rango de Fechas</option>
                        <option value="productos_vendidos">Productos Más Vendidos</option>
                        <option value="ventas_cliente">Ventas por Cliente</option>
                        <option value="ganancias_rango">Ganancias (Ventas vs Compras)</option>
                        <option value="inventario_actual">Inventario Actual</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="fecha_inicio" class="form-label">Fecha Inicio</label>
                    <input type="date" id="fecha_inicio" class="form-control">
                </div>
                <div class="col-md-3">
                    <label for="fecha_fin" class="form-label">Fecha Fin</label>
                    <input type="date" id="fecha_fin" class="form-control">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary w-100">Generar</button>
                </div>
            </form>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary" id="report-title">Resultados del Reporte</h6>
            <button id="print-report-btn" class="btn btn-sm btn-secondary no-print" style="display: none;"><i class="bi bi-printer me-1"></i> Imprimir</button>
        </div>
        <div class="card-body">
            <div id="report-results" class="table-responsive">
                <p class="text-center text-muted">Seleccione un tipo de reporte y un rango de fechas para ver los resultados.</p>
            </div>
        </div>
    </div>
</div>

<?php include 'footer.php'; ?>