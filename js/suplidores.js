// Archivo: js/suplidores.js
function initSuplidores() {
    createManagementUI({ tabId: 'suplidores-content', entity: 'supplier', title: 'Gestión de Suplidores', noun: 'Suplidor', icon: 'bi-truck', headers: ['Empresa', 'Contacto', 'Teléfono'] });
    loadSuppliers();
}

function loadSuppliers() { if (!$('#suplidores-content').length) return; apiCall('suplidores.php').done(data => { suppliers = data; const $table = $('#suplidores-content').find('tbody'); $table.empty(); suppliers.forEach(s => { $table.append(`<tr><td>${s.company}</td><td>${s.contact || 'N/A'}</td><td>${s.phone}</td><td><button class="btn btn-sm btn-outline-primary edit-btn" data-id="${s.id}" data-type="supplier"><i class="bi bi-pencil"></i></button> <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${s.id}" data-type="supplier"><i class="bi bi-trash"></i></button></td></tr>`); }); }).fail(() => showToast('Error al cargar suplidores.', 'Error', true)); }
