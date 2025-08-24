<?php // Archivo: imprimir_pos.php (NUEVO) ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Recibo de Venta</title>
    <style>
        body {
            font-family: 'Courier New', Courier, monospace;
            font-size: 12px;
            color: #000;
            background-color: #fff;
            width: 80mm;
            margin: 0;
            padding: 5mm;
        }
        .receipt-container {
            width: 100%;
        }
        .header, .footer {
            text-align: center;
        }
        .header .logo {
            max-width: 60mm;
            max-height: 40px;
            margin-bottom: 5px;
        }
        .info-section {
            margin-top: 10px;
            border-top: 1px dashed #000;
            border-bottom: 1px dashed #000;
            padding: 5px 0;
        }
        .info-section p {
            margin: 0;
            line-height: 1.4;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 2px 0;
        }
        th {
            border-bottom: 1px solid #000;
            text-align: left;
        }
        .text-right {
            text-align: right;
        }
        .item-row .imeis {
            font-size: 10px;
            color: #555;
            padding-left: 10px;
        }
        .totals {
            margin-top: 10px;
            border-top: 1px solid #000;
            padding-top: 5px;
        }
        .totals .row {
            display: flex;
            justify-content: space-between;
        }
        .totals .row.total {
            font-weight: bold;
            font-size: 14px;
        }
        .footer {
            margin-top: 20px;
        }
        @media print {
            body {
                margin: 0;
                padding: 0;
            }
        }
    </style>
</head>
<body>
    <div class="receipt-container">
        <div id="loader" style="text-align: center;">Cargando recibo...</div>
        <div id="receipt-content" style="display: none;">
            <div class="header">
                <img src="" id="company-logo-img" class="logo" alt="Logo">
                <p id="company-name" style="font-weight: bold;"></p>
                <p id="company-address"></p>
                <p id="company-phone"></p>
                <p id="company-rnc"></p>
            </div>
            <div class="info-section">
                <p><strong>Factura #:</strong> <span id="invoice-id"></span></p>
                <p><strong>Fecha:</strong> <span id="invoice-date"></span></p>
                <p><strong>Cliente:</strong> <span id="customer-name"></span></p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Producto</th>
                        <th>Cant.</th>
                        <th class="text-right">Total</th>
                    </tr>
                </thead>
                <tbody id="items-table">
                    <!-- Items se insertan aqu¨ª -->
                </tbody>
            </table>
            <div class="totals">
                <div class="row">
                    <span>Subtotal:</span>
                    <span id="subtotal-val"></span>
                </div>
                <div class="row">
                    <span>ITBIS:</span>
                    <span id="tax-val"></span>
                </div>
                <div class="row total">
                    <span>TOTAL:</span>
                    <span id="total-val"></span>
                </div>
            </div>
            <div class="footer">
                <div class="footer-note" id="invoice-comment"></div>
            </div>
        </div>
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
                // Empresa
                $('#company-logo-img').attr('src', data.empresa.logo_url || '');
                if (!data.empresa.logo_url) $('#company-logo-img').hide();
                $('#company-name').text(data.empresa.nombre_empresa);
                $('#company-address').text(data.empresa.direccion);
                $('#company-phone').text('Tel: ' + data.empresa.telefono);
                $('#company-rnc').text('RNC: ' + data.empresa.rnc);

                // Factura
                $('#invoice-id').text(data.documento.id);
                $('#invoice-date').text(new Date(data.documento.fecha).toLocaleString('es-DO'));
                $('#customer-name').text(data.documento.cliente_nombre);

                // Items
                const $itemsTable = $('#items-table');
                data.items.forEach(item => {
                    let itemHtml = `<tr class="item-row"><td>${item.quantity}x ${item.producto_nombre}</td><td></td><td class="text-right">$${parseFloat(item.total).toFixed(2)}</td></tr>`;
                    if (item.imeis && item.imeis.length > 0) {
                        itemHtml += `<tr class="item-row"><td colspan="3" class="imeis">IMEIs: ${item.imeis.join(', ')}</td></tr>`;
                    }
                    $itemsTable.append(itemHtml);
                });

                // Totales
                $('#subtotal-val').text('$' + parseFloat(data.documento.subtotal).toFixed(2));
                $('#tax-val').text('$' + parseFloat(data.documento.tax).toFixed(2));
                $('#total-val').text('$' + parseFloat(data.documento.total).toFixed(2));
                
                if (data.empresa.comentario_factura) {
                    $('#invoice-comment').text(data.empresa.comentario_factura);
                }
                
                $('#loader').hide();
                $('#receipt-content').show();


                // Imprimir y cerrar
                window.print();
                setTimeout(() => window.close(), 500);

            }).fail(function() {
                $('#loader').text('Error al cargar los datos de la factura.');
            });
        });
    </script>
</body>
</html>
