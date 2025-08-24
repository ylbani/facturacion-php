// Archivo: js/dashboard.js
function initDashboard() {
    loadDashboardData();
}

function loadDashboardData() {
    apiCall('dashboard.php').done(data => {
        $('#kpi-sales').text(formatCurrency(data.ventas_mes));
        $('#kpi-invoices').text(data.facturas_mes);
        $('#kpi-purchases').text(formatCurrency(data.compras_mes));
        $('#kpi-customers').text(data.total_clientes);
        const $topProducts = $('#top-products-table').empty();
        if (data.top_productos.length > 0) {
            data.top_productos.forEach(p => $topProducts.append(`<tr><td>${p.name}</td><td>${p.cantidad_vendida}</td></tr>`));
        } else {
            $topProducts.append('<tr><td colspan="2" class="text-center">No hay datos de ventas este mes.</td></tr>');
        }
        const $lowStock = $('#low-stock-table').empty();
        if (data.low_stock_productos.length > 0) {
            data.low_stock_productos.forEach(p => $lowStock.append(`<tr><td>${p.name}</td><td><span class="badge bg-danger">${p.stock}</span></td></tr>`));
        } else {
            $lowStock.append('<tr><td colspan="2" class="text-center">No hay productos con bajo stock.</td></tr>');
        }
    }).fail(() => showToast('Error al cargar datos del dashboard.', 'Error', true));
}