// Archivo: js/main.js (ACTUALIZADO)
// Contiene la lógica principal, variables globales y el orquestador de carga.

// ##### CONFIGURACIÓN Y VARIABLES GLOBALES #####
const API_BASE_URL = 'http://localhost:8012/facturacion-php/api'; 
let users = [], products = [], customers = [], suppliers = [], categories = [], invoiceItems = [], purchaseItems = [], productsToImport = [];
let dataModal, importModal, imeiEntryModal, imeiSelectionModal, appToast;
let posCustomerCreation = false; // Flag para el flujo de creación de cliente desde el POS

// --- DEFINICIÓN DE FUNCIONES COMPARTIDAS ---
const showToast = (message, title = 'Notificación', isError = false) => { $('#toast-title').text(title); $('#toast-message').text(message); $('#appToast').removeClass('bg-success bg-danger text-white').addClass(isError ? 'bg-danger text-white' : 'bg-success text-white'); appToast.show(); };
const formatCurrency = (value) => new Intl.NumberFormat('es-DO', { style: 'currency', currency: 'DOP' }).format(parseFloat(value));

function apiCall(endpoint, method = 'GET', data = null, isFormData = false) { 
    const token = sessionStorage.getItem('authToken'); 
    if (!token) { 
        window.location.href = 'login.html'; 
        return $.Deferred().reject('No token found').promise(); 
    } 
    const ajaxConfig = { 
        url: `${API_BASE_URL}/${endpoint}`, 
        method: method, 
        dataType: 'json', 
        headers: { 'Authorization': `Bearer ${token}` }, 
        error: function(jqXHR) { 
            if (jqXHR.status === 403) { 
                showToast('Tu sesión ha expirado o no tienes permiso. Serás redirigido.', 'Error de Acceso', true); 
                setTimeout(() => { sessionStorage.clear(); window.location.href = 'login.html'; }, 3000); 
            } 
        } 
    }; 
    if (isFormData) { 
        ajaxConfig.data = data; 
        ajaxConfig.processData = false; 
        ajaxConfig.contentType = false; 
    } else { 
        ajaxConfig.contentType = 'application/json'; 
        ajaxConfig.data = data ? JSON.stringify(data) : null; 
    } 
    return $.ajax(ajaxConfig); 
}

const modalConfigs = {
    product: { title: 'Gestión de Producto', fields: `<input type="hidden" id="id" name="id"><input type="hidden" id="imagen_url_actual" name="imagen_url_actual"><div class="col-md-8"><label for="name" class="form-label">Nombre</label><input type="text" class="form-control" id="name" name="name" required></div><div class="col-md-4"><label for="stock" class="form-label">Stock Actual</label><input type="number" class="form-control" id="stock" name="stock" readonly></div><div class="col-md-6"><label for="categoria_id" class="form-label">Categoría</label><select id="categoria_id" name="categoria_id" class="form-select" required></select></div><div class="col-md-6"><label for="price" class="form-label">Precio</label><div class="input-group"><span class="input-group-text">$</span><input type="number" class="form-control" id="price" name="price" min="0" step="0.01" required></div></div><div class="col-md-8"><label for="imagen" class="form-label">Subir Nueva Imagen</label><input type="file" class="form-control" id="imagen" name="imagen" accept="image/*"></div><div class="col-md-4 text-center"><img id="image-preview" src="https://placehold.co/100x100/eee/ccc?text=Vista+Previa" class="img-thumbnail" style="max-height: 100px;"></div>` },
    customer: { title: 'Gestión de Cliente', fields: `<input type="hidden" id="id" name="id"><div class="col-12"><label for="name" class="form-label">Nombre</label><input type="text" class="form-control" id="name" name="name" required></div><div class="col-12"><label for="phone" class="form-label">Teléfono</label><input type="tel" class="form-control" id="phone" name="phone"></div><div class="col-12"><label for="email" class="form-label">Email</label><input type="email" class="form-control" id="email" name="email"></div>` },
    supplier: { title: 'Gestión de Suplidor', fields: `<input type="hidden" id="id" name="id"><div class="col-12"><label for="company" class="form-label">Empresa</label><input type="text" class="form-control" id="company" name="company" required></div><div class="col-12"><label for="contact" class="form-label">Contacto</label><input type="text" class="form-control" id="contact" name="contact"></div><div class="col-12"><label for="phone" class="form-label">Teléfono</label><input type="tel" class="form-control" id="phone" name="phone"></div>` },
    user: { title: 'Gestión de Usuario', fields: `<input type="hidden" id="id" name="id"><div class="col-md-6"><label for="username" class="form-label">Username</label><input type="text" class="form-control" id="username" name="username" required></div><div class="col-md-6"><label for="full_name" class="form-label">Nombre Completo</label><input type="text" class="form-control" id="full_name" name="full_name" required></div><div class="col-12"><label for="password" class="form-label">Contraseña</label><input type="password" class="form-control" id="password" name="password" placeholder="Dejar en blanco para no cambiar"><small class="form-text text-muted">Mínimo 6 caracteres. Requerido para nuevos usuarios.</small></div><div class="col-md-6"><label for="role" class="form-label">Rol</label><select id="role" name="role" class="form-select"><option value="vendedor">Vendedor</option><option value="admin">Administrador</option></select></div><div class="col-md-6"><label class="form-label">Estado</label><div class="form-check form-switch fs-5 mt-2"><input class="form-check-input" type="checkbox" id="is_active" name="is_active" checked><label class="form-check-label" for="is_active">Activo</label></div></div>`},
    category: { title: 'Gestión de Categoría', fields: `<input type="hidden" id="id" name="id"><div class="col-12"><label for="nombre" class="form-label">Nombre</label><input type="text" class="form-control" id="nombre" name="nombre" required></div><div class="col-12"><label for="descripcion" class="form-label">Descripción</label><textarea class="form-control" id="descripcion" name="descripcion"></textarea></div>`}
};

function createManagementUI(config) { const importBtn = config.entity === 'product' ? `<button class="btn btn-info btn-sm ms-2" id="import-product-btn"><i class="bi bi-file-earmark-spreadsheet me-1"></i> Importar</button>` : ''; const newBtn = config.hideNewButton ? '' : `<button class="btn btn-primary btn-sm new-btn" data-type="${config.entity}"><i class="bi ${config.icon} me-1"></i> Nuevo ${config.noun}</button>`; $(`#${config.tabId}`).html(`<div class="card"><div class="card-header d-flex justify-content-between align-items-center"><h2 class="h4 mb-0">${config.title}</h2><div>${newBtn}${importBtn}</div></div><div class="card-body"><div class="table-responsive"><table class="table table-hover align-middle"><thead class="table-light"><tr>${config.headers.map(h => `<th>${h}</th>`).join('')}<th>Acciones</th></tr></thead><tbody></tbody></table></div></div></div>`); }
function createFormUI(config) { $(`#${config.tabId}`).html(`<div class="card"><div class="card-header"><h2 class="h4 mb-0">${config.title}</h2></div><div class="card-body"><form id="${config.formId}" class="row g-3">${config.fields}</form></div><div class="card-footer text-end"><button type="submit" class="btn btn-primary" form="${config.formId}">Guardar Cambios</button></div></div>`); }

function openModalFor(type, id = null) {
    const config = modalConfigs[type];
    $('#modal-title').text(config.title);
    $('#data-form').html(config.fields).data('type', type);
    
    if (type === 'product') {
        const $catSelect = $('#data-form #categoria_id');
        $catSelect.html('<option value="">Seleccione una categoría</option>');
        categories.forEach(cat => {
            $catSelect.append(`<option value="${cat.id}">${cat.nombre}</option>`);
        });
        $('#data-form #imagen').on('change', function() {
            if (this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = (e) => $('#image-preview').attr('src', e.target.result);
                reader.readAsDataURL(this.files[0]);
            }
        });
    }

    if(id) {
        const dataMap = { product: products, customer: customers, supplier: suppliers, user: users, category: categories };
        const item = dataMap[type].find(i => i.id == id);
        if(item) {
            Object.keys(item).forEach(key => {
                const el = $(`#data-form #${key}`);
                if (el.is(':checkbox')) { el.prop('checked', item[key]); }
                else { el.val(item[key]); }
            });
            if (type === 'product') {
                $('#image-preview').attr('src', item.imagen_url || 'https://placehold.co/100x100/eee/ccc?text=Vista+Previa');
                $('#imagen_url_actual').val(item.imagen_url || '');
            }
        }
    } else {
        $('#data-form #id').val('');
        if (type === 'product') {
            $('#data-form #stock').val(0);
        }
    }
    dataModal.show();
}

function initializePage() {
    if (currentPage === 'pos.php') {
        $('body').addClass('pos-mode-active');
        initPOS();
    } else {
        $('body').removeClass('pos-mode-active');
        if (currentPage === 'dashboard.php') initDashboard();
        if (currentPage === 'productos.php') initProductos();
        if (currentPage === 'clientes.php') initClientes();
        if (currentPage === 'suplidores.php') initSuplidores();
        if (currentPage === 'ventas.php') initVentas();
        if (currentPage === 'compras.php') initCompras();
        if (currentPage === 'configuracion.php') initConfiguracion();
        if (currentPage === 'reportes.php') initReportes();
    }
}

// --- EJECUCIÓN PRINCIPAL ---
$(document).ready(function() {
    dataModal = new bootstrap.Modal(document.getElementById('data-modal'));
    importModal = new bootstrap.Modal(document.getElementById('import-modal'));
    imeiEntryModal = new bootstrap.Modal(document.getElementById('imei-entry-modal'));
    imeiSelectionModal = new bootstrap.Modal(document.getElementById('imei-selection-modal'));
    appToast = new bootstrap.Toast(document.getElementById('appToast'));

    const userData = JSON.parse(sessionStorage.getItem('userData'));
    $('#user-fullname').text(userData.fullName);
    $('#user-role').text(userData.role.charAt(0).toUpperCase() + userData.role.slice(1));
    if (userData.role === 'admin') { $('.admin-only').show(); }
    
    $.when(
        apiCall('productos.php'),
        apiCall('clientes.php'),
        apiCall('suplidores.php'),
        apiCall('categorias.php')
    ).done(function(productsData, customersData, suppliersData, categoriesData) {
        products = productsData[0];
        customers = customersData[0];
        suppliers = suppliersData[0];
        categories = categoriesData[0];
        initializePage();
    }).fail(function() {
        showToast('Error crítico al cargar datos iniciales. La aplicación puede no funcionar correctamente.', 'Error de Carga', true);
    });

    // --- EVENT LISTENERS GLOBALES ---
    $(document).on('click', '.new-btn', function() {
        const type = $(this).data('type');
        if (type === 'invoice') {
            $('#ventas-historial-view').hide();
            $('#ventas-formulario-view').show();
        } else if (type === 'purchase') {
            $('#compras-historial-view').hide();
            $('#compras-formulario-view').show();
        } else {
            openModalFor(type);
        }
    });
    $(document).on('click', '.edit-btn', function() { openModalFor($(this).data('type'), $(this).data('id')); });
    $(document).on('click', '.delete-btn', function() {
        const type = $(this).data('type');
        const id = $(this).data('id');
        const endpointMap = {
            product: 'productos.php',
            customer: 'clientes.php',
            supplier: 'suplidores.php',
            user: 'usuarios.php',
            category: 'categorias.php'
        };
        const endpoint = `${endpointMap[type]}?id=${id}`;
        Swal.fire({
            title: '¿Estás seguro?',
            text: "¡No podrás revertir esta acción!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Sí, ¡eliminar!',
            cancelButtonText: 'Cancelar'
        }).then((result) => {
            if (result.isConfirmed) {
                apiCall(endpoint, 'DELETE').done(res => {
                    Swal.fire('¡Eliminado!', res.message, 'success');
                    initializePage();
                }).fail(() => Swal.fire('Error', 'No se pudo eliminar el registro.', 'error'));
            }
        });
    });
    $(document).on('click', '.print-btn', function() {
        const type = $(this).data('type');
        const id = $(this).data('id');
        const url = `imprimir_${type}.php?id=${id}`;
        window.open(url, '_blank');
    });

    // NUEVO: Listener para el botón de crear cliente desde el POS
    $(document).on('click', '#swal-new-customer-btn', function() {
        posCustomerCreation = true;
        Swal.close();
        openModalFor('customer');
    });

    $('#data-form').on('submit', function(e) {
        e.preventDefault();
        const type = $(this).data('type');
        
        if (type === 'product' || type === 'empresa') {
            const formData = new FormData(this);
            const id = formData.get('id');
            const method = 'POST'; 
            if (id) {
                formData.append('_method', 'PUT'); 
            }
            const endpoint = type === 'product' ? 'productos.php' : 'empresa.php';
            apiCall(endpoint, method, formData, true).done(res => { showToast(res.message); dataModal.hide(); initializePage(); }).fail(res => showToast(res.responseJSON?.message || `Error al guardar ${type}.`, 'Error', true));
        } else {
            const id = $('#id').val();
            let data = {};
            $(this).serializeArray().forEach(item => { data[item.name] = item.value; });
            if(type === 'user') { data.is_active = $('#is_active').is(':checked'); }
            
            const endpointMap = {
                customer: 'clientes.php',
                supplier: 'suplidores.php',
                user: 'usuarios.php',
                category: 'categorias.php'
            };
            const fileName = endpointMap[type];
            const endpoint = id ? `${fileName}?id=${id}` : fileName;
            const method = id ? 'PUT' : 'POST';
            apiCall(endpoint, method, data).done(res => {
                showToast(res.message);
                dataModal.hide();
                // Si se creó un cliente desde el POS, recargar los datos y reabrir el proceso de venta
                if (type === 'customer' && posCustomerCreation) {
                    posCustomerCreation = false;
                    apiCall('clientes.php').done(data => {
                        customers = data;
                        processSale(); // Re-abrir el modal de selección de cliente
                    });
                } else {
                    initializePage();
                }
            }).fail(() => showToast(`Error al guardar.`, 'Error', true));
        }
    });

    $('#logout-btn').on('click', function() { sessionStorage.clear(); window.location.href = 'login.html'; });
});