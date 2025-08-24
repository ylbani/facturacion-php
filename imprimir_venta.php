<?php // Archivo: imprimir_venta.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Factura de Venta</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #fff; }
        .invoice-box { max-width: 800px; margin: auto; padding: 30px; border: 1px solid #eee; box-shadow: 0 0 10px rgba(0, 0, 0, .15); font-size: 16px; line-height: 24px; font-family: 'Helvetica Neue', 'Helvetica', Helvetica, Arial, sans-serif; color: #555; }
        .invoice-box table { width: 100%; line-height: inherit; text-align: left; border-collapse: collapse; }
        .invoice-box table td { padding: 5px; vertical-align: top; }
        .invoice-box table tr.top table td { padding-bottom: 20px; }
        .invoice-box table tr.top table td.title img { max-width: 150px; }
        .invoice-box table tr.information table td { padding-bottom: 40px; }
        .invoice-box table tr.heading td { background: #eee; border-bottom: 1px solid #ddd; font-weight: bold; }
        .invoice-box table tr.details td { padding-bottom: 20px; }
        .invoice-box table tr.item td{ border-bottom: 1px solid #eee; }
        .invoice-box table tr.item.last td { border-bottom: none; }
        .invoice-box table tr.total td:nth-child(2) { border-top: 2px solid #eee; font-weight: bold; }
        .company-logo { max-width: 150px; max-height: 100px; }
        .footer-note { margin-top: 30px; text-align: center; font-size: 12px; color: #777; white-space: pre-wrap; }
        @media print {
            .no-print { display: none; }
            .invoice-box { box-shadow: none; border: 0; margin: 0; padding: 0; }
        }
    </style>
</head>
<body>
    <div class="invoice-box">
        <div id="loader" class="text-center p-5">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Cargando...</span>
            </div>
            <p class="mt-2">Cargando datos de la factura...</p>
        </div>
        <div id="invoice-content" style="display: none;">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td colspan="4">
                        <table>
                            <tr>
                                <td class="title">
                                    <img src="" id="company-logo-img" class="company-logo" alt="Logo de la empresa">
                                </td>
                                <td style="text-align: right;">
                                    Factura #: <strong id="invoice-id"></strong><br>
                                    Fecha: <span id="invoice-date"></span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="information">
                    <td colspan="4">
                        <table>
                            <tr>
                                <td>
                                    <strong id="company-name"></strong><br>
                                    <span id="company-address"></span><br>
                                    <span id="company-phone"></span><br>
                                    <span id="company-email"></span>
                                </td>
                                <td style="text-align: right;">
                                    <strong>Cliente:</strong><br>
                                    <span id="customer-name"></span><br>
                                    <span id="customer-phone"></span><br>
                                    <span id="customer-email"></span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="heading">
                    <td>Producto</td>
                    <td style="text-align: center;">Cantidad</td>
                    <td style="text-align: right;">Precio Unit.</td>
                    <td style="text-align: right;">Subtotal</td>
                </tr>
                <tbody id="invoice-items-table">
                    <!-- Los items se insertarán aquí -->
                </tbody>
                <tfoot>
                    <tr class="total">
                        <td colspan="3" style="text-align: right;">Subtotal:</td>
                        <td style="text-align: right;" id="subtotal-val"></td>
                    </tr>
                     <tr class="total">
                        <td colspan="3" style="text-align: right;">ITBIS (18%):</td>
                        <td style="text-align: right;" id="tax-val"></td>
                    </tr>
                     <tr class="total">
                        <td colspan="3" style="text-align: right;"><strong>Total:</strong></td>
                        <td style="text-align: right;"><strong id="total-val"></strong></td>
                    </tr>
                </tfoot>
            </table>
            <div class="footer-note" id="invoice-comment"></div>
        </div>
    </div>
    <div class="text-center mt-4 no-print">
        <button onclick="window.print();" class="btn btn-primary">Imprimir Factura</button>
        <a href="javascript:window.close();" class="btn btn-secondary">Cerrar</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const invoiceId = urlParams.get('id');
            const token = sessionStorage.getItem('authToken');

            if (!invoiceId) {
                $('#loader').text('ID de factura no encontrado.');
                return;
            }

            $.ajax({
                url: `api/imprimir.php?tipo=venta&id=${invoiceId}`,
                method: 'GET',
                headers: { 'Authorization': `Bearer ${token}` },
                dataType: 'json'
            }).done(function(data) {
                // Llenar datos de la empresa
                $('#company-logo-img').attr('src', data.empresa.logo_url || 'https://placehold.co/150x80?text=Logo');
                $('#company-name').text(data.empresa.nombre_empresa);
                $('#company-address').text(data.empresa.direccion);
                $('#company-phone').text('Tel: ' + data.empresa.telefono);
                $('#company-email').text(data.empresa.email);

                // Llenar datos del cliente y factura
                $('#invoice-id').text(data.documento.id);
                $('#invoice-date').text(new Date(data.documento.fecha).toLocaleDateString('es-ES'));
                $('#customer-name').text(data.documento.cliente_nombre);
                $('#customer-phone').text(data.documento.cliente_telefono);
                $('#customer-email').text(data.documento.cliente_email);

                // Llenar items
                const $itemsTable = $('#invoice-items-table');
                data.items.forEach(item => {
                    let imeiHtml = '';
                    if (item.imeis && item.imeis.length > 0) {
                        imeiHtml = `<br><small class="text-muted">IMEIs: ${item.imeis.join(', ')}</small>`;
                    }
                    $itemsTable.append(`<tr class="item"><td>${item.producto_nombre}${imeiHtml}</td><td style="text-align: center;">${item.quantity}</td><td style="text-align: right;">$${parseFloat(item.price).toFixed(2)}</td><td style="text-align: right;">$${parseFloat(item.total).toFixed(2)}</td></tr>`);
                });

                // Llenar totales
                $('#subtotal-val').text('$' + parseFloat(data.documento.subtotal).toFixed(2));
                $('#tax-val').text('$' + parseFloat(data.documento.tax).toFixed(2));
                $('#total-val').text('$' + parseFloat(data.documento.total).toFixed(2));
                
                // Añadir el comentario de la factura
                if (data.empresa.comentario_factura) {
                    $('#invoice-comment').text(data.empresa.comentario_factura);
                }

                $('#loader').hide();
                $('#invoice-content').show();
            }).fail(function() {
                $('#loader').text('Error al cargar los datos de la factura.');
            });
        });
    </script>
</body>
</html>
