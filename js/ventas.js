// Archivo: js/ventas.js (ACTUALIZADO)
let currentSaleItem = {};

function initVentas() {
    // CORRECCIÓN: Se eliminó 'Acciones' del array de headers para evitar duplicados.
    createManagementUI({ tabId: 'ventas-historial-view', entity: 'invoice', title: 'Historial de Ventas', noun: 'Venta', icon: 'bi-receipt-cutoff', headers: ['ID', 'Fecha', 'Cliente', 'Total'] });
    loadInvoiceHistory();
    populateVentasSelects();
    $('#invoice-date').val(new Date().toISOString().split('T')[0]);
    
    $('#invoice-customer, #invoice-product').select2({ theme: 'bootstrap-5', width: '100%', placeholder: "Seleccione una opción" });

    $('#add-product-to-invoice').on('click', function() {
        const productId = $('#invoice-product').val();
        if (!productId) return showToast('Seleccione un producto.', 'Error', true);
        
        const product = products.find(p => p.id == productId);
        if (!product) return showToast('Producto no encontrado. Por favor, recargue la página.', 'Error', true);

        const category = categories.find(c => c.id == product.categoria_id);
        currentSaleItem = { ...product };

        if (category && category.nombre.toLowerCase() === 'telefono') {
            apiCall(`imeis.php?producto_id=${productId}`).done(imeis => {
                const $container = $('#imei-selection-container').empty();
                if (imeis.length === 0) {
                    $container.html('<p class="text-danger">No hay IMEIs disponibles para este producto.</p>');
                    $('#confirm-imei-selection').prop('disabled', true);
                } else {
                    imeis.forEach(imei => {
                        $container.append(`<div class="form-check"><input class="form-check-input imei-select-check" type="checkbox" value="${imei.imei}" id="imei-pos-${imei.id}"><label class="form-check-label" for="imei-pos-${imei.id}">${imei.imei}</label></div>`);
                    });
                    $('#confirm-imei-selection').prop('disabled', false);
                }
                imeiSelectionModal.show();
            });
        } else {
            const quantity = parseInt($('#invoice-quantity').val());
            if (!quantity || quantity <= 0) return showToast('Ingrese una cantidad válida.', 'Error', true);
            if (quantity > product.stock) return showToast(`Stock insuficiente (disponible: ${product.stock}).`, 'Error', true);
            
            const existingItem = invoiceItems.find(item => item.id == productId && (!item.imeis || item.imeis.length === 0));
            if (existingItem) {
                existingItem.quantity += quantity;
                existingItem.total = existingItem.quantity * existingItem.price;
            } else {
                invoiceItems.push({ ...product, quantity, total: product.price * quantity });
            }
            renderInvoiceItems();
        }
    });

    $('#confirm-imei-selection').on('click', function() {
        const selectedImeis = [];
        $('.imei-select-check:checked').each(function() {
            selectedImeis.push($(this).val());
        });

        if (selectedImeis.length > 0) {
            invoiceItems.push({
                ...currentSaleItem,
                quantity: selectedImeis.length,
                total: currentSaleItem.price * selectedImeis.length,
                imeis: selectedImeis
            });
            renderInvoiceItems();
        }
        imeiSelectionModal.hide();
    });

    $(document).on('click', '.remove-invoice-item', function() { invoiceItems.splice($(this).data('index'), 1); renderInvoiceItems(); });
    $('#btn-volver-historial-ventas').on('click', () => { $('#ventas-formulario-view').hide(); $('#ventas-historial-view').show(); clearInvoiceForm(); });
    $('#invoice-form').on('submit', function(e) { e.preventDefault(); if (invoiceItems.length === 0) return showToast('Añade productos a la factura.', 'Error', true); const customerId = $('#invoice-customer').val(); if (!customerId) return showToast('Selecciona un cliente.', 'Error', true); const customer = customers.find(c => c.id == customerId); const subtotal = invoiceItems.reduce((sum, item) => sum + item.total, 0); const tax = subtotal * 0.18; const invoiceData = { customer: { id: customer.id, name: customer.name }, date: $('#invoice-date').val(), subtotal: subtotal.toFixed(2), tax: tax.toFixed(2), total: (subtotal + tax).toFixed(2), items: invoiceItems.map(i => ({ id: i.id, quantity: i.quantity, price: i.price, total: i.total, imeis: i.imeis || [] })) }; apiCall('facturas.php', 'POST', invoiceData).done(res => { showToast(res.message); $('#btn-volver-historial-ventas').click(); initializePage(); }).fail(() => showToast('No se pudo crear la factura.', 'Error', true)); });

    $(document).on('change', '.price-input', function() {
        const index = $(this).data('index');
        const newPrice = parseFloat($(this).val());
        
        if (isNaN(newPrice) || newPrice < 0) {
            $(this).val(invoiceItems[index].price.toFixed(2));
            showToast('Precio inválido.', 'Error', true);
            return;
        }

        invoiceItems[index].price = newPrice;
        invoiceItems[index].total = newPrice * invoiceItems[index].quantity;

        $(this).closest('tr').find('.item-total').text(formatCurrency(invoiceItems[index].total));
        updateInvoiceTotals();
    });
}

function loadInvoiceHistory() { 
    if (!$('#ventas-historial-view').length) return; 
    apiCall('facturas.php').done(data => { 
        const $table = $('#ventas-historial-view').find('tbody'); 
        $table.empty(); 
        data.forEach(i => { 
            const printButton = `<button class="btn btn-sm btn-outline-info print-btn" data-id="${i.id}" data-type="venta"><i class="bi bi-eye"></i></button>`;
            $table.append(`<tr><td class="font-monospace small">${i.id}</td><td>${new Date(i.fecha).toLocaleDateString('es-ES', { timeZone: 'UTC' })}</td><td>${i.cliente_nombre}</td><td class="fw-bold">${formatCurrency(i.total)}</td><td>${printButton}</td></tr>`); 
        }); 
    }).fail(() => showToast('Error al cargar historial de ventas.', 'Error', true)); 
}

function renderInvoiceItems() { 
    const $tbody = $('#invoice-items-body').empty(); 
    invoiceItems.forEach((item, index) => { 
        let imeiHtml = ''; 
        if (item.imeis && item.imeis.length > 0) { 
            imeiHtml = `<br><small class="text-muted">IMEIs: ${item.imeis.join(', ')}</small>`; 
        }
        const priceInput = `
            <div class="input-group input-group-sm" style="width: 120px;">
                <span class="input-group-text">$</span>
                <input type="number" class="form-control price-input" data-index="${index}" value="${parseFloat(item.price).toFixed(2)}" step="0.01" min="0">
            </div>`;
        
        $tbody.append(`<tr><td>${item.name}${imeiHtml}</td><td>${item.quantity}</td><td>${priceInput}</td><td class="fw-bold item-total">${formatCurrency(item.total)}</td><td><button type="button" class="btn btn-sm btn-outline-danger remove-invoice-item" data-index="${index}"><i class="bi bi-x-circle"></i></button></td></tr>`); 
    }); 
    updateInvoiceTotals(); 
}

function updateInvoiceTotals() { const subtotal = invoiceItems.reduce((sum, item) => sum + item.total, 0); const tax = subtotal * 0.18; $('#invoice-subtotal').text(formatCurrency(subtotal)); $('#invoice-tax').text(formatCurrency(tax)); $('#invoice-total').text(formatCurrency(subtotal + tax)); }
function clearInvoiceForm() { $('#invoice-form')[0].reset(); $('#invoice-date').val(new Date().toISOString().split('T')[0]); $('#invoice-customer, #invoice-product').val(null).trigger('change'); invoiceItems = []; renderInvoiceItems(); }
function populateVentasSelects() { const $invoiceCustomer = $('#invoice-customer'); $invoiceCustomer.html('<option></option>'); customers.forEach(c => { const option = new Option(c.name, c.id, false, false); $invoiceCustomer.append(option); }); $invoiceCustomer.trigger('change'); const $invoiceProduct = $('#invoice-product'); $invoiceProduct.html('<option></option>'); products.forEach(p => { if (p.stock > 0) { const option = new Option(`${p.name} - (Stock: ${p.stock})`, p.id, false, false); $invoiceProduct.append(option); } }); $invoiceProduct.trigger('change'); }
