// Archivo: js/pos.js (ACTUALIZADO)
let cartItems = [];
let currentSaleItemPOS = {};

function initPOS() {
    loadCategoriesForPOS();
    loadProductsForPOS();
    $('#product-search').on('keyup', function() { const searchTerm = $(this).val().toLowerCase(); const filteredProducts = products.filter(p => p.name.toLowerCase().includes(searchTerm)); renderProducts(filteredProducts); });
    $(document).on('click', '.category-filter-btn', function(e) { e.preventDefault(); $('.category-filter-btn').removeClass('active'); $(this).addClass('active'); const categoryId = $(this).data('id'); if (categoryId === 'all') { renderProducts(products); } else { const filteredProducts = products.filter(p => p.categoria_id == categoryId); renderProducts(filteredProducts); } });
    $(document).on('click', '.add-to-cart-btn', function() { const productId = $(this).data('id'); const product = products.find(p => p.id == productId); if (!product) return; const category = categories.find(c => c.id == product.categoria_id); currentSaleItemPOS = { ...product }; if (category && category.nombre.toLowerCase() === 'telefono') { apiCall(`imeis.php?producto_id=${productId}`).done(imeis => { const $container = $('#imei-selection-container').empty(); if (imeis.length === 0) { $container.html('<p class="text-danger">No hay IMEIs disponibles para este producto.</p>'); $('#confirm-imei-selection').prop('disabled', true); } else { imeis.forEach(imei => { $container.append(`<div class="form-check"><input class="form-check-input imei-select-check" type="checkbox" value="${imei.imei}" id="imei-pos-${imei.id}"><label class="form-check-label" for="imei-pos-${imei.id}">${imei.imei}</label></div>`); }); $('#confirm-imei-selection').prop('disabled', false); } imeiSelectionModal.show(); }); } else { addToCart(product.id, 1); } });
    $('#confirm-imei-selection').on('click', function() { const selectedImeis = []; $('.imei-select-check:checked').each(function() { selectedImeis.push($(this).val()); }); if (selectedImeis.length > 0) { addToCart(currentSaleItemPOS.id, selectedImeis.length, selectedImeis); } imeiSelectionModal.hide(); });
    $('#clear-cart-btn').on('click', clearCart);
    $(document).on('click', '.cart-quantity-btn', function() { const index = $(this).data('index'); const change = $(this).data('change'); updateCartQuantity(index, change); });
    $(document).on('click', '.remove-from-cart-btn', function() { const index = $(this).data('index'); cartItems.splice(index, 1); renderCart(); });
    $(document).on('change', '.cart-price-input', function() { const index = $(this).data('index'); const newPrice = parseFloat($(this).val()); if (isNaN(newPrice) || newPrice < 0) { $(this).val(cartItems[index].price.toFixed(2)); showToast('Precio inválido.', 'Error', true); return; } cartItems[index].price = newPrice; renderCart(); });
    $('#itbis-toggle').on('change', updateCartSummary);
    $('#process-sale-btn').on('click', processSale);
}

function loadCategoriesForPOS() {
    const $container = $('#pos-categories').empty();
    $container.append(`<li class="nav-item"><a class="nav-link category-filter-btn active" href="#" data-id="all">Todos</a></li>`);
    categories.forEach(cat => {
        $container.append(`<li class="nav-item"><a class="nav-link category-filter-btn" href="#" data-id="${cat.id}">${cat.nombre}</a></li>`);
    });
}

function loadProductsForPOS() {
    renderProducts(products);
}

function renderProducts(productsToRender) {
    const $grid = $('#product-grid').empty();
    if (productsToRender.length === 0) {
        $grid.html('<p class="text-center text-muted w-100">No se encontraron productos.</p>');
        return;
    }
    productsToRender.forEach(p => {
        const disabled = p.stock <= 0 ? 'disabled' : '';
        const stockBadge = p.stock > 0 ? `<span class="badge bg-success">${p.stock} en stock</span>` : `<span class="badge bg-danger">Agotado</span>`;
        const card = `
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card product-card h-100">
                    <img src="${p.imagen_url || '[https://placehold.co/300x200/eee/ccc?text=Producto](https://placehold.co/300x200/eee/ccc?text=Producto)'}" class="card-img-top" alt="${p.name}">
                    <div class="card-body d-flex flex-column">
                        <h6 class="card-title">${p.name}</h6>
                        <p class="card-text mt-auto"><strong>${formatCurrency(p.price)}</strong></p>
                    </div>
                    <div class="card-footer d-flex justify-content-between align-items-center">
                        ${stockBadge}
                        <button class="btn btn-sm btn-outline-primary add-to-cart-btn" data-id="${p.id}" ${disabled}><i class="bi bi-cart-plus"></i></button>
                    </div>
                </div>
            </div>
        `;
        $grid.append(card);
    });
}

function addToCart(productId, quantity, imeis = []) {
    const product = products.find(p => p.id == productId);
    if (!product) return;
    const existingItemIndex = cartItems.findIndex(item => item.id == productId && (imeis.length === 0 && (!item.imeis || item.imeis.length === 0)));
    if (existingItemIndex > -1 && imeis.length === 0) {
        cartItems[existingItemIndex].quantity += quantity;
    } else {
        cartItems.push({ id: product.id, name: product.name, price: product.price, quantity: quantity, imeis: imeis });
    }
    renderCart();
}

function renderCart() {
    const $list = $('#cart-items-list').empty();
    if (cartItems.length === 0) {
        $list.html('<p class="text-center text-muted mt-4">El carrito está vacío</p>');
        $('#process-sale-btn').prop('disabled', true);
        updateCartSummary();
        return;
    }
    cartItems.forEach((item, index) => {
        const imeiHtml = item.imeis.length > 0 ? `<br><small class="text-muted">${item.imeis.join(', ')}</small>` : '';
        const quantityControls = item.imeis.length > 0 ? `<span class="quantity">${item.quantity}</span>` : `<button class="btn btn-sm cart-quantity-btn" data-index="${index}" data-change="-1">-</button><span class="quantity mx-2">${item.quantity}</span><button class="btn btn-sm cart-quantity-btn" data-index="${index}" data-change="1">+</button>`;
        const priceInput = `<input type="number" class="form-control form-control-sm cart-price-input" data-index="${index}" value="${parseFloat(item.price).toFixed(2)}" style="width: 80px;">`;
        const itemHtml = `
            <div class="cart-item">
                <div class="item-info">
                    <strong>${item.name}</strong>${imeiHtml}
                    ${priceInput}
                </div>
                <div class="item-controls d-flex align-items-center">
                    ${quantityControls}
                    <button class="btn btn-sm btn-outline-danger ms-2 remove-from-cart-btn" data-index="${index}"><i class="bi bi-trash"></i></button>
                </div>
            </div>
        `;
        $list.append(itemHtml);
    });
    $('#process-sale-btn').prop('disabled', false);
    updateCartSummary();
}

function updateCartQuantity(index, change) {
    const item = cartItems[index];
    if (item.quantity + change <= 0) {
        cartItems.splice(index, 1);
    } else {
        const product = products.find(p => p.id == item.id);
        if (item.quantity + change > product.stock) {
            showToast(`No hay suficiente stock para ${product.name}.`, 'Stock Insuficiente', true);
            return;
        }
        item.quantity += change;
    }
    renderCart();
}

function updateCartSummary() {
    const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
    const includeItbis = $('#itbis-toggle').is(':checked');
    const tax = includeItbis ? subtotal * 0.18 : 0;
    const total = subtotal + tax;
    $('#cart-subtotal').text(formatCurrency(subtotal));
    $('#cart-tax').text(formatCurrency(tax));
    $('#cart-total').text(formatCurrency(total));
}

function clearCart() {
    cartItems = [];
    renderCart();
}

async function processSale() {
    const { value: customerId } = await Swal.fire({
        title: 'Seleccionar Cliente',
        html: `
            <div class="input-group">
                <select id="swal-customer-select" class="form-select"></select>
                <button type="button" id="swal-new-customer-btn" class="btn btn-outline-primary" title="Nuevo Cliente">
                    <i class="bi bi-person-plus-fill"></i>
                </button>
            </div>`,
        showCancelButton: true,
        confirmButtonText: 'Confirmar Venta',
        cancelButtonText: 'Cancelar',
        didOpen: () => {
            const $select = $('#swal-customer-select');
            $select.select2({
                theme: 'bootstrap-5',
                dropdownParent: $('.swal2-container'),
                placeholder: 'Busque un cliente...'
            });
            $select.html('<option></option>');
            customers.forEach(c => $select.append(new Option(c.name, c.id, false, false)));
        },
        preConfirm: () => {
            return $('#swal-customer-select').val();
        }
    });

    if (customerId) {
        const customer = customers.find(c => c.id == customerId);
        const subtotal = cartItems.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const includeItbis = $('#itbis-toggle').is(':checked');
        const tax = includeItbis ? subtotal * 0.18 : 0;
        const total = subtotal + tax;

        const ventaPayload = {
            customer: { id: customer.id, name: customer.name },
            date: new Date().toISOString().split('T')[0],
            subtotal: subtotal.toFixed(2),
            tax: tax.toFixed(2),
            total: total.toFixed(2),
            items: cartItems.map(i => ({ id: i.id, quantity: i.quantity, price: i.price, total: i.price * i.quantity, imeis: i.imeis || [] }))
        };

        apiCall('facturas.php', 'POST', ventaPayload).done(res => {
            Swal.fire('¡Éxito!', 'La venta se ha registrado correctamente.', 'success');
            
            if (res.factura_id) {
                window.open(`imprimir_pos.php?id=${res.factura_id}`, '_blank');
            }

            clearCart();
            apiCall('productos.php').done(data => products = data);
        }).fail(() => Swal.fire('Error', 'No se pudo registrar la venta.', 'error'));
    }
}