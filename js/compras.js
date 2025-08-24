// Archivo: js/compras.js (ACTUALIZADO)
let currentPurchaseItem = {};

function initCompras() {
    // CORRECCIÓN: Se eliminó 'Acciones' del array de headers para evitar duplicados.
    createManagementUI({ tabId: 'compras-historial-view', entity: 'purchase', title: 'Historial de Compras', noun: 'Compra', icon: 'bi-cart-plus', headers: ['ID', 'Fecha', 'Suplidor', 'Ref. Factura', 'Total'] });
    loadPurchaseHistory();
    populateComprasSelects();
    $('#purchase-date').val(new Date().toISOString().split('T')[0]);
    
    // CORRECCIÓN: Inicializar Select2 aquí
    $('#purchase-supplier, #purchase-product').select2({ theme: 'bootstrap-5', width: '100%', placeholder: "Seleccione una opción" });

    $('#add-product-to-purchase').on('click', function() {
        const productId = $('#purchase-product').val();
        if (!productId) return showToast('Seleccione un producto.', 'Error', true);
        const quantity = parseInt($('#purchase-quantity').val());
        const cost = parseFloat($('#purchase-cost').val());
        if (!quantity || quantity <= 0 || !cost || cost < 0) return showToast('Complete todos los campos del producto.', 'Error', true);
        
        const product = products.find(p => p.id == productId);
        if(!product) return showToast('Producto no encontrado.', 'Error', true);
        
        const category = categories.find(c => c.id == product.categoria_id);
        currentPurchaseItem = { id: product.id, name: product.name, quantity, costo: cost, subtotal: cost * quantity, imeis: [] };
        
        if (category && category.nombre.toLowerCase() === 'telefono') {
            const $form = $('#imei-entry-form').empty();
            for (let i = 0; i < quantity; i++) {
                $form.append(`<div class="mb-2"><label class="form-label">IMEI ${i + 1}</label><input type="text" class="form-control imei-input" required></div>`);
            }
            imeiEntryModal.show();
        } else {
            purchaseItems.push(currentPurchaseItem);
            renderPurchaseItems();
        }
    });

    $('#confirm-imei-entry').on('click', function() {
        const imeis = [];
        let isValid = true;
        $('.imei-input').each(function() {
            const imei = $(this).val().trim();
            if (imei === '') {
                isValid = false;
            }
            imeis.push(imei);
        });

        if (!isValid) {
            showToast('Por favor, ingrese todos los IMEIs.', 'Error', true);
            return;
        }
        
        currentPurchaseItem.imeis = imeis;
        purchaseItems.push(currentPurchaseItem);
        renderPurchaseItems();
        imeiEntryModal.hide();
    });

    $(document).on('click', '.remove-purchase-item', function() { purchaseItems.splice($(this).data('index'), 1); renderPurchaseItems(); });
    $('#btn-volver-historial-compras').on('click', () => { $('#compras-formulario-view').hide(); $('#compras-historial-view').show(); clearPurchaseForm(); });
    $('#purchase-form').on('submit', function(e) { e.preventDefault(); if (purchaseItems.length === 0) return showToast('Añade productos a la compra.', 'Error', true); const suplidor_id = $('#purchase-supplier').val(); if (!suplidor_id) return showToast('Selecciona un suplidor.', 'Error', true); const total = purchaseItems.reduce((sum, item) => sum + item.subtotal, 0); const purchaseData = { suplidor_id: suplidor_id, fecha: $('#purchase-date').val(), referencia: $('#purchase-ref').val(), total: total.toFixed(2), items: purchaseItems.map(i => ({ id: i.id, quantity: i.quantity, costo: i.costo, subtotal: i.subtotal, imeis: i.imeis || [] })) }; apiCall('compras.php', 'POST', purchaseData).done(res => { showToast(res.message); $('#btn-volver-historial-compras').click(); initializePage(); }).fail((jqXHR) => { const errorMsg = jqXHR.responseJSON ? jqXHR.responseJSON.message : "No se pudo registrar la compra."; showToast(errorMsg, 'Error', true); }); });
}

function loadPurchaseHistory() { if (!$('#compras-historial-view').length) return; apiCall('compras.php').done(data => { const $table = $('#compras-historial-view').find('tbody'); $table.empty(); data.forEach(p => { const printButton = `<button class="btn btn-sm btn-outline-info print-btn" data-id="${p.id}" data-type="compra"><i class="bi bi-eye"></i></button>`; $table.append(`<tr><td>${p.id}</td><td>${new Date(p.fecha).toLocaleDateString('es-ES', {timeZone:'UTC'})}</td><td>${p.suplidor_nombre}</td><td>${p.referencia_factura || 'N/A'}</td><td class="fw-bold">${formatCurrency(p.total)}</td><td>${printButton}</td></tr>`); }); }).fail(() => showToast('Error al cargar historial de compras.', 'Error', true)); }
function renderPurchaseItems() { const $tbody = $('#purchase-items-body').empty(); purchaseItems.forEach((item, index) => { let imeiHtml = ''; if (item.imeis && item.imeis.length > 0) { imeiHtml = `<br><small class="text-muted">IMEIs: ${item.imeis.join(', ')}</small>`; } $tbody.append(`<tr><td>${item.name}${imeiHtml}</td><td>${item.quantity}</td><td>${formatCurrency(item.costo)}</td><td class="fw-bold">${formatCurrency(item.subtotal)}</td><td><button type="button" class="btn btn-sm btn-outline-danger remove-purchase-item" data-index="${index}"><i class="bi bi-x-circle"></i></button></td></tr>`); }); updatePurchaseTotal(); }
function updatePurchaseTotal() { const total = purchaseItems.reduce((sum, item) => sum + item.subtotal, 0); $('#purchase-total').text(formatCurrency(total)); }
function clearPurchaseForm() { $('#purchase-form')[0].reset(); $('#purchase-date').val(new Date().toISOString().split('T')[0]); $('#purchase-supplier, #purchase-product').val(null).trigger('change'); purchaseItems = []; renderPurchaseItems(); }
function populateComprasSelects() { const $purchaseSupplier = $('#purchase-supplier'); $purchaseSupplier.html('<option></option>'); suppliers.forEach(s => { const option = new Option(s.company, s.id, false, false); $purchaseSupplier.append(option); }); $purchaseSupplier.trigger('change'); const $purchaseProduct = $('#purchase-product'); $purchaseProduct.html('<option></option>'); products.forEach(p => { const option = new Option(p.name, p.id, false, false); $purchaseProduct.append(option); }); $purchaseProduct.trigger('change'); }
