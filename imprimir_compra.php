<?php // Archivo: imprimir_compra.php ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Detalle de Compra</title>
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
            <p class="mt-2">Cargando datos de la compra...</p>
        </div>
        <div id="purchase-content" style="display: none;">
            <table cellpadding="0" cellspacing="0">
                <tr class="top">
                    <td colspan="4">
                        <table>
                            <tr>
                                <td class="title">
                                    <img src="" id="company-logo-img" class="company-logo" alt="Logo de la empresa">
                                </td>
                                <td style="text-align: right;">
                                    Orden de Compra #: <strong id="purchase-id"></strong><br>
                                    Fecha: <span id="purchase-date"></span><br>
                                    Ref. Factura: <span id="purchase-ref"></span>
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
                                    <strong>Comprado por:</strong><br>
                                    <strong id="company-name"></strong><br>
                                    <span id="company-address"></span><br>
                                    <span id="company-phone"></span><br>
                                    <span id="company-email"></span>
                                </td>
                                <td style="text-align: right;">
                                    <strong>Proveedor:</strong><br>
                                    <span id="supplier-name"></span><br>
                                    <span id="supplier-contact"></span><br>
                                    <span id="supplier-phone"></span>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr class="heading">
                    <td>Producto</td>
                    <td style="text-align: center;">Cantidad</td>
                    <td style="text-align: right;">Costo Unit.</td>
                    <td style="text-align: right;">Subtotal</td>
                </tr>
                <tbody id="purchase-items-table">
                    <!-- Los items se insertarán aquí -->
                </tbody>
                <tr class="total">
                    <td colspan="3" style="text-align: right;"><strong>Total de la Compra:</strong></td>
                    <td style="text-align: right;"><strong id="total-val"></strong></td>
                </tr>
            </table>
        </div>
    </div>
    <div class="text-center mt-4 no-print">
        <button onclick="window.print();" class="btn btn-primary">Imprimir Orden</button>
        <a href="javascript:window.close();" class="btn btn-secondary">Cerrar</a>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script>
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            const purchaseId = urlParams.get('id');
            const token = sessionStorage.getItem('authToken');

            if (!purchaseId) {
                $('#loader').text('ID de compra no encontrado.');
                return;
            }

            $.ajax({
                url: `api/imprimir.php?tipo=compra&id=${purchaseId}`,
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

                // Llenar datos del proveedor y compra
                $('#purchase-id').text(data.documento.id);
                $('#purchase-date').text(new Date(data.documento.fecha).toLocaleDateString('es-ES'));
                $('#purchase-ref').text(data.documento.referencia_factura || 'N/A');
                $('#supplier-name').text(data.documento.suplidor_nombre);
                $('#supplier-contact').text(data.documento.suplidor_contacto);
                $('#supplier-phone').text(data.documento.suplidor_telefono);

                // Llenar items
                const $itemsTable = $('#purchase-items-table');
                data.items.forEach(item => {
                    $itemsTable.append(`<tr class="item"><td>${item.producto_nombre}</td><td style="text-align: center;">${item.quantity}</td><td style="text-align: right;">$${parseFloat(item.costo_unitario).toFixed(2)}</td><td style="text-align: right;">$${parseFloat(item.subtotal).toFixed(2)}</td></tr>`);
                });

                // Llenar total
                $('#total-val').text('$' + parseFloat(data.documento.total).toFixed(2));
                
                $('#loader').hide();
                $('#purchase-content').show();
            }).fail(function() {
                $('#loader').text('Error al cargar los datos de la compra.');
            });
        });
    </script>
</body>
</html>
