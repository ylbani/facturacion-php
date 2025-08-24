// Archivo: js/reportes.js (ACTUALIZADO)
function initReportes() {
    // Establecer fechas por defecto
    const today = new Date();
    const firstDayOfMonth = new Date(today.getFullYear(), today.getMonth(), 1);
    $('#fecha_inicio').val(firstDayOfMonth.toISOString().split('T')[0]);
    $('#fecha_fin').val(today.toISOString().split('T')[0]);

    // Ocultar/mostrar fechas según el tipo de reporte
    $('#report-type').on('change', function() {
        if ($(this).val() === 'inventario_actual') {
            $('#fecha_inicio, #fecha_fin').closest('div').hide();
        } else {
            $('#fecha_inicio, #fecha_fin').closest('div').show();
        }
    }).trigger('change');

    $('#report-form').on('submit', function(e) {
        e.preventDefault();
        const reportType = $('#report-type').val();
        const fecha_inicio = $('#fecha_inicio').val();
        const fecha_fin = $('#fecha_fin').val();

        let payload = {
            tipo: reportType,
            fecha_inicio: fecha_inicio,
            fecha_fin: fecha_fin
        };

        if (reportType !== 'inventario_actual' && (!fecha_inicio || !fecha_fin)) {
            showToast('Debe seleccionar un rango de fechas.', 'Error', true);
            return;
        }

        apiCall('reportes.php', 'POST', payload).done(function(data) {
            renderReport(reportType, data);
        }).fail(function() {
            showToast('Error al generar el reporte.', 'Error', true);
        });
    });

    $('#print-report-btn').on('click', function() {
        const reportTitle = $('#report-title').text();
        const printContents = document.getElementById('report-results').innerHTML;
        const originalContents = document.body.innerHTML;
        document.body.innerHTML = `<html><head><title>${reportTitle}</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head><body><h2 class="text-center my-4">${reportTitle}</h2>${printContents}</body></html>`;
        window.print();
        document.body.innerHTML = originalContents;
        location.reload(); // Recargar para restaurar los eventos
    });
}

function renderReport(type, data) {
    const $resultsContainer = $('#report-results').empty();
    const $printButton = $('#print-report-btn');
    
    if (data.length === 0) {
        $resultsContainer.html('<p class="text-center text-muted">No se encontraron resultados para los filtros seleccionados.</p>');
        $printButton.hide();
        return;
    }

    let headers, rows, tableHtml;
    let reportTitle = $('#report-type option:selected').text();
    $('#report-title').text(reportTitle);

    switch (type) {
        case 'ventas_rango':
            headers = ['ID Factura', 'Fecha', 'Cliente', 'Total'];
            rows = data.map(item => `<tr><td>${item.id}</td><td>${new Date(item.fecha).toLocaleDateString('es-ES')}</td><td>${item.cliente_nombre}</td><td>${formatCurrency(item.total)}</td></tr>`).join('');
            tableHtml = `<table class="table table-bordered table-striped"><thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows}</tbody></table>`;
            break;
        case 'productos_vendidos':
            headers = ['Producto', 'Cantidad Vendida', 'Total Venta'];
            rows = data.map(item => `<tr><td>${item.name}</td><td>${item.cantidad_total}</td><td>${formatCurrency(item.venta_total)}</td></tr>`).join('');
            tableHtml = `<table class="table table-bordered table-striped"><thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows}</tbody></table>`;
            break;
        case 'ventas_cliente':
            headers = ['Cliente', 'Nº Facturas', 'Total Comprado'];
            rows = data.map(item => `<tr><td>${item.cliente_nombre}</td><td>${item.numero_facturas}</td><td>${formatCurrency(item.total_comprado)}</td></tr>`).join('');
            tableHtml = `<table class="table table-bordered table-striped"><thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows}</tbody></table>`;
            break;
        case 'inventario_actual':
            headers = ['Producto', 'Categoría', 'Stock Actual', 'Precio Venta', 'Valor Total Inventario'];
            rows = data.map(item => `<tr><td>${item.name}</td><td>${item.categoria_nombre || 'N/A'}</td><td>${item.stock}</td><td>${formatCurrency(item.price)}</td><td>${formatCurrency(item.valor_total)}</td></tr>`).join('');
            tableHtml = `<table class="table table-bordered table-striped"><thead><tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr></thead><tbody>${rows}</tbody></table>`;
            break;
        case 'ganancias_rango':
            const summary = data[0];
            const gananciaClass = summary.ganancia_bruta >= 0 ? 'text-success' : 'text-danger';
            tableHtml = `
                <table class="table table-bordered" style="max-width: 500px; margin: auto;">
                    <tbody>
                        <tr>
                            <td>Total Ventas</td>
                            <td class="text-end fw-bold">${formatCurrency(summary.total_ventas)}</td>
                        </tr>
                        <tr>
                            <td>Total Compras</td>
                            <td class="text-end fw-bold">${formatCurrency(summary.total_compras)}</td>
                        </tr>
                        <tr class="table-primary">
                            <td class="fw-bold">Ganancia Bruta</td>
                            <td class="text-end fw-bold ${gananciaClass}">${formatCurrency(summary.ganancia_bruta)}</td>
                        </tr>
                    </tbody>
                </table>`;
            break;
    }

    $resultsContainer.html(tableHtml);
    $printButton.show();
}

if (window.location.pathname.endsWith('reportes.php')) {
    $(document).ready(initReportes);
}