// Archivo: js/clientes.js
function initClientes() {
    createManagementUI({ tabId: 'clientes-content', entity: 'customer', title: 'Gestión de Clientes', noun: 'Cliente', icon: 'bi-person-plus', headers: ['Nombre', 'Teléfono', 'Email'] });
    loadCustomers();
}

function loadCustomers() { if (!$('#clientes-content').length) return; apiCall('clientes.php').done(data => { customers = data; const $table = $('#clientes-content').find('tbody'); $table.empty(); customers.forEach(c => { $table.append(`<tr><td>${c.name}</td><td>${c.phone}</td><td>${c.email || 'N/A'}</td><td><button class="btn btn-sm btn-outline-primary edit-btn" data-id="${c.id}" data-type="customer"><i class="bi bi-pencil"></i></button> <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${c.id}" data-type="customer"><i class="bi bi-trash"></i></button></td></tr>`); }); }).fail(() => showToast('Error al cargar clientes.', 'Error', true)); }
