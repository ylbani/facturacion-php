// Archivo: js/configuracion.js (ACTUALIZADO)

function initConfiguracion() {
    createManagementUI({ tabId: 'usuarios-content', entity: 'user', title: 'Gestión de Usuarios', noun: 'Usuario', icon: 'bi-person-plus-fill', headers: ['Username', 'Nombre Completo', 'Rol', 'Estado'] });
    createManagementUI({ tabId: 'categorias-content', entity: 'category', title: 'Gestión de Categorías', noun: 'Categoría', icon: 'bi-tag-fill', headers: ['Nombre', 'Descripción'] });
    
    // NUEVO: Se añade el campo comentario_factura al formulario
    const formFields = `
        <input type="hidden" id="logo_url_actual" name="logo_url_actual">
        <div class="col-md-6"><label for="nombre_empresa" class="form-label">Nombre Empresa</label><input type="text" class="form-control" id="nombre_empresa" name="nombre_empresa"></div>
        <div class="col-md-6"><label for="rnc" class="form-label">RNC</label><input type="text" class="form-control" id="rnc" name="rnc"></div>
        <div class="col-12"><label for="direccion" class="form-label">Dirección</label><textarea class="form-control" id="direccion" name="direccion" rows="2"></textarea></div>
        <div class="col-md-6"><label for="telefono" class="form-label">Teléfono</label><input type="tel" class="form-control" id="telefono" name="telefono"></div>
        <div class="col-md-6"><label for="email" class="form-label">Email</label><input type="email" class="form-control" id="email" name="email"></div>
        <div class="col-12"><label for="comentario_factura" class="form-label">Comentario al Pie de Factura</label><textarea class="form-control" id="comentario_factura" name="comentario_factura" rows="3" placeholder="Ej: Gracias por su compra. Garantía válida por 30 días."></textarea></div>
        <div class="col-md-8"><label for="logo" class="form-label">Logo de la Empresa</label><input type="file" class="form-control" id="logo" name="logo" accept="image/*"></div>
        <div class="col-md-4 text-center"><img id="logo-preview" src="[https://placehold.co/150x80/eee/ccc?text=Logo](https://placehold.co/150x80/eee/ccc?text=Logo)" class="img-thumbnail" style="max-height: 80px;"></div>
    `;
    createFormUI({ tabId: 'empresa-content', formId: 'empresa-form', title: 'Datos Generales de la Empresa', fields: formFields });
    
    loadUsers();
    loadCompanyData();
    loadCategories();

    $('#empresa-form').on('submit', function(e) {
        e.preventDefault();
        const formData = new FormData(this);
        apiCall('empresa.php', 'POST', formData, true)
            .done(res => { 
                showToast(res.message); 
                loadCompanyData(); 
            })
            .fail(() => showToast('Error al guardar.', 'Error', true));
    });

    $('#empresa-content').on('change', '#logo', function() {
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = (e) => $('#logo-preview').attr('src', e.target.result);
            reader.readAsDataURL(this.files[0]);
        }
    });
}

function loadUsers() { if (!$('#usuarios-content').length) return; apiCall('usuarios.php').done(data => { users = data; const $table = $('#usuarios-content').find('tbody'); $table.empty(); data.forEach(u => { const statusBadge = u.is_active ? `<span class="badge bg-success">Activo</span>` : `<span class="badge bg-danger">Inactivo</span>`; $table.append(`<tr><td>${u.username}</td><td>${u.full_name}</td><td>${u.role}</td><td>${statusBadge}</td><td><button class="btn btn-sm btn-outline-primary edit-btn" data-id="${u.id}" data-type="user"><i class="bi bi-pencil"></i></button></td></tr>`); }); }).fail(() => showToast('Error al cargar usuarios.', 'Error', true)); }
function loadCompanyData() { if (!$('#empresa-content').length) return; apiCall('empresa.php').done(data => { if(data) { Object.keys(data).forEach(key => { $(`#empresa-form #${key}`).val(data[key]); }); $('#logo-preview').attr('src', data.logo_url || '[https://placehold.co/150x80/eee/ccc?text=Logo](https://placehold.co/150x80/eee/ccc?text=Logo)'); $('#logo_url_actual').val(data.logo_url || ''); } }).fail(() => showToast('Error al cargar datos de la empresa.', 'Error', true)); }
function loadCategories() { if (!$('#categorias-content').length) return; apiCall('categorias.php').done(data => { categories = data; const $table = $('#categorias-content').find('tbody'); $table.empty(); data.forEach(c => { $table.append(`<tr><td>${c.nombre}</td><td>${c.descripcion || ''}</td><td><button class="btn btn-sm btn-outline-primary edit-btn" data-id="${c.id}" data-type="category"><i class="bi bi-pencil"></i></button> <button class="btn btn-sm btn-outline-danger delete-btn" data-id="${c.id}" data-type="category"><i class="bi bi-trash"></i></button></td></tr>`); }); }).fail(() => showToast('Error al cargar categorías.', 'Error', true)); }
