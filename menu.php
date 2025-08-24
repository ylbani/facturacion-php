<?php // Archivo: menu.php (ACTUALIZADO) ?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Facturación</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <style>
        body { background-color: #f8f9fa; font-family: 'Segoe UI', sans-serif; }
        .sidebar { position: fixed; top: 0; left: 0; bottom: 0; z-index: 100; padding: 0; box-shadow: inset -1px 0 0 rgba(0, 0, 0, .1); background-color: #fff; display: flex; flex-direction: column; transition: margin-left .3s; }
        .sidebar-header { padding: 1.1rem 1rem; border-bottom: 1px solid #dee2e6;}
        .sidebar-sticky { position: relative; flex-grow: 1; overflow-y: auto;}
        .sidebar-footer { padding: 1rem; border-top: 1px solid #dee2e6; }
        .nav-link { font-weight: 500; color: #333; }
        .nav-link .bi { margin-right: 8px; }
        .nav-link.active { color: #0d6efd; background-color: #e9f2ff; }
        main { padding-top: 24px; transition: margin-left .3s, width .3s; }
        .card { border: none; box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1); }
        .kpi-card .card-body { display: flex; align-items: center; }
        .kpi-card .kpi-icon { font-size: 2.5rem; margin-right: 1rem; }
        .admin-only { display: none; }
        .select2-container--bootstrap-5 .select2-selection { font-size: 1rem; min-height: calc(1.5em + .75rem + 2px); padding: .375rem .75rem; }
        .select2-container--bootstrap-5 .select2-selection--single .select2-selection__arrow { top: 50%; transform: translateY(-50%); }
        .select2-container--bootstrap-5 .select2-dropdown { font-size: 1rem; }
        #import-preview-container { max-height: 300px; overflow-y: auto; }
        .product-image { width: 40px; height: 40px; object-fit: cover; border-radius: 0.35rem; border: 1px solid #dee2e6; }
        @media print { .no-print { display: none; } }
        
        /* --- NUEVO: Estilos para el modo POS --- */
        .pos-mode-active #sidebarMenu {
            margin-left: -280px; /* Ancho aproximado del sidebar para ocultarlo */
        }
        .pos-mode-active main {
            margin-left: 0 !important;
            width: 100% !important;
            padding-left: 1rem !important;
            padding-right: 1rem !important;
        }
        .pos-container { display: flex; height: calc(100vh - 24px); }
        .pos-sidebar { flex: 0 0 200px; background: #fff; border-right: 1px solid #dee2e6; overflow-y: auto; }
        .pos-main { flex: 1; display: flex; flex-direction: column; }
        .pos-header { padding: 1rem; background: #fff; border-bottom: 1px solid #dee2e6; }
        .pos-grid { display: flex; flex-wrap: wrap; flex: 1; overflow-y: auto; padding: 1rem; align-content: flex-start; }
        .product-card { cursor: pointer; transition: transform 0.2s; }
        .product-card:hover { transform: translateY(-5px); box-shadow: 0 .5rem 1rem rgba(0,0,0,.15)!important; }
        .product-card .card-img-top { height: 120px; object-fit: cover; }
        .pos-cart { flex: 0 0 350px; background: #fff; border-left: 1px solid #dee2e6; display: flex; flex-direction: column; }
        .cart-header { padding: 1rem; border-bottom: 1px solid #dee2e6; display: flex; justify-content: space-between; align-items: center; }
        .cart-items { flex: 1; overflow-y: auto; padding: 1rem; }
        .cart-item { display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; }
        .cart-item .item-info { display: flex; flex-direction: column; }
        .cart-summary { padding: 1rem; border-top: 1px solid #dee2e6; }
        .summary-item { display: flex; justify-content: space-between; margin-bottom: 0.5rem; }
        .summary-item.total { font-size: 1.2rem; font-weight: bold; }
    </style>
</head>
<body>
    <script>
        if (!sessionStorage.getItem('authToken')) {
            document.body.innerHTML = `<div class="vh-100 d-flex justify-content-center align-items-center text-center"><div><h1>Acceso Denegado</h1><p class="lead">Por favor, <a href="index.html">inicia sesión</a> para continuar.</p></div></div>`;
            throw new Error("Auth token not found. Halting script execution.");
        }
    </script>
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <nav id="sidebarMenu" class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="sidebar-header">
                     <div class="d-flex align-items-center">
                        <img src="1024.png" alt="Logo de la Empresa" style="max-height: 50px; width: auto;">
                        <h1 class="h4 mb-0 ms-2 text-dark">Facturación</h1>
                    </div>
                </div>
                <div class="sidebar-sticky">
                    <?php $currentPage = basename($_SERVER['PHP_SELF']); ?>
                    <ul class="nav nav-pills flex-column p-2">
                        <li class="nav-item"><a href="dashboard.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?>"><i class="bi bi-grid-1x2-fill"></i> Dashboard</a></li>
                        <li class="nav-item"><a href="pos.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'pos.php') ? 'active' : ''; ?>"><i class="bi bi-shop-window"></i> Punto de Venta</a></li>
                        <li class="nav-item"><a href="ventas.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'ventas.php') ? 'active' : ''; ?>"><i class="bi bi-receipt-cutoff"></i> Ventas</a></li>
                        <li class="nav-item"><a href="compras.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'compras.php') ? 'active' : ''; ?>"><i class="bi bi-cart-plus"></i> Compras</a></li>
                        <li class="nav-item"><a href="productos.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'productos.php') ? 'active' : ''; ?>"><i class="bi bi-box-seam"></i> Productos</a></li>
                        <li class="nav-item"><a href="clientes.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'clientes.php') ? 'active' : ''; ?>"><i class="bi bi-people"></i> Clientes</a></li>
                        <li class="nav-item"><a href="suplidores.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'suplidores.php') ? 'active' : ''; ?>"><i class="bi bi-truck"></i> Suplidores</a></li>
                        <li class="nav-item"><a href="reportes.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'reportes.php') ? 'active' : ''; ?>"><i class="bi bi-file-earmark-bar-graph"></i> Reportes</a></li>
                        <li class="nav-item mt-3 admin-only"><hr></li>
                        <li class="nav-item admin-only"><a href="configuracion.php" class="nav-link w-100 text-start <?php echo ($currentPage == 'configuracion.php') ? 'active' : ''; ?>"><i class="bi bi-gear-fill"></i> Configuración</a></li>
                    </ul>
                </div>
                <div class="sidebar-footer">
                     <div class="d-flex align-items-center mb-2">
                        <i class="bi bi-person-circle me-2 fs-4"></i>
                        <div>
                            <strong id="user-fullname" class="d-block"></strong>
                            <small id="user-role" class="text-muted"></small>
                        </div>
                    </div>
                    <button id="logout-btn" class="btn btn-outline-danger btn-sm w-100">Cerrar Sesión</button>
                </div>
            </nav>
            <!-- Main Content -->
            <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4">