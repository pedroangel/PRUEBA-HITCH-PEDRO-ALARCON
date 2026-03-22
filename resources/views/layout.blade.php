<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="shortcut icon" href="https://hitch.cl/assets/img/logo/favicon.webp" type="image/x-icon">
    <title>{{ env('APP_NAME') }}</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="//cdn.datatables.net/2.1.6/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="//cdn.datatables.net/responsive/2.5.0/css/responsive.dataTables.min.css">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:ital,wght@0,300..900;1,300..900&display=swap" rel="stylesheet">
    
    <!-- jQuery -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Figtree', sans-serif;
            font-size: 90%;
            background-color: #f0f2f5;
            min-height: 100vh;
        }
        
        .app-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: 280px;
            background: linear-gradient(135deg, #1a2a3a 0%, #0f1a24 100%);
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 1000;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: #2c3e2c;
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: #5a6e7a;
            border-radius: 5px;
        }
        
        .main-content {
            flex: 1;
            margin-left: 280px;
            padding: 20px;
            transition: all 0.3s ease;
            width: 100%;
            max-width: calc(100% - 280px);
            overflow-x: hidden;
        }
        
        .content-card {
            background: #fff;
            border-radius: 16px;
            box-shadow: 0 2px 15px rgba(0,0,0,0.08);
            overflow: hidden;
            min-height: calc(100vh - 40px);
            width: 100%;
        }
        
        .mobile-menu-btn {
            display: none;
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: #fff;
            border: none;
            border-radius: 10px;
            padding: 12px 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.15);
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .mobile-menu-btn:hover {
            background: #f0f0f0;
            transform: scale(1.05);
        }
        
        .sidebar-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.5);
            z-index: 999;
            backdrop-filter: blur(3px);
        }
        
        .dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
        }
        
        .dataTables_wrapper .dataTable {
            width: 100% !important;
        }
        
        .table-responsive {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                width: 280px;
            }
            
            .sidebar.active {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                padding: 70px 12px 12px 12px;
                max-width: 100%;
            }
            
            .mobile-menu-btn {
                display: block;
            }
            
            .sidebar-overlay.active {
                display: block;
            }
            
            .content-card {
                border-radius: 12px;
                min-height: calc(100vh - 85px);
            }
            
            .dataTables_wrapper .dataTables_length,
            .dataTables_wrapper .dataTables_filter,
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_paginate {
                float: none;
                text-align: center;
                margin-bottom: 10px;
            }
            
            .dataTables_wrapper .dataTables_filter input {
                width: 90%;
                margin: 0 auto;
            }
            
            .dataTables_wrapper .dataTables_paginate {
                display: flex;
                justify-content: center;
                flex-wrap: wrap;
            }
            
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                padding: 0.3rem 0.6rem;
                margin: 2px;
            }
        }
        
        @media (min-width: 769px) and (max-width: 1024px) {
            .sidebar {
                width: 260px;
            }
            
            .main-content {
                margin-left: 260px;
                padding: 20px;
                max-width: calc(100% - 260px);
            }
        }
        
        .table-responsive-custom {
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }
        
        @media (max-width: 768px) {
            .table td, .table th {
                white-space: normal;
                word-break: break-word;
                min-width: 100px;
            }
        }
        
        .content-card {
            animation: fadeInUp 0.4s ease;
        }
        
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .action-icons {
            display: inline-flex;
            gap: 12px;
            align-items: center;
            justify-content: center;
        }
        
        .action-icon {
            font-size: 1.2rem;
            transition: all 0.2s ease;
            text-decoration: none;
        }
        
        .action-icon:hover {
            transform: scale(1.15);
        }
        
        .action-icon.edit {
            color: #ffc107;
        }
        
        .action-icon.edit:hover {
            color: #ff9800;
        }
        
        .action-icon.delete {
            color: #dc3545;
        }
        
        .action-icon.delete:hover {
            color: #c82333;
        }
        
        .alert {
            border: none;
            border-radius: 12px;
            animation: slideIn 0.3s ease;
        }
        
        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        .container, .container-fluid, .row, .col, [class*="col-"] {
            overflow-x: hidden;
        }
    </style>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="//cdn.datatables.net/2.1.6/js/dataTables.min.js"></script>
    <script src="//cdn.datatables.net/responsive/2.5.0/js/dataTables.responsive.min.js"></script>
</head>

<body>
    <button class="mobile-menu-btn" id="mobileMenuBtn">
        <i class="fas fa-bars fa-lg"></i>
    </button>
    
    <div class="sidebar-overlay" id="sidebarOverlay"></div>
    
    <div class="app-wrapper">
        <aside class="sidebar" id="sidebar">
            @include('main')
        </aside>
        
        <main class="main-content">
            <div class="content-card">
                @yield('content')
            </div>
        </main>
    </div>
    
    <script>
        const mobileMenuBtn = document.getElementById('mobileMenuBtn');
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebarOverlay');
        
        function toggleMenu() {
            sidebar.classList.toggle('active');
            overlay.classList.toggle('active');
            document.body.style.overflow = sidebar.classList.contains('active') ? 'hidden' : '';
            if (typeof $.fn.DataTable !== 'undefined') {
                setTimeout(function() {
                    $.fn.DataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
                }, 300);
            }
        }
        
        function closeMenu() {
            sidebar.classList.remove('active');
            overlay.classList.remove('active');
            document.body.style.overflow = '';
            if (typeof $.fn.DataTable !== 'undefined') {
                setTimeout(function() {
                    $.fn.DataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
                }, 100);
            }
        }
        
        mobileMenuBtn.addEventListener('click', toggleMenu);
        overlay.addEventListener('click', closeMenu);
        
        if (window.innerWidth <= 768) {
            document.querySelectorAll('.sidebar a').forEach(link => {
                link.addEventListener('click', () => {
                    closeMenu();
                });
            });
        }
        
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                closeMenu();
            } else {
                document.querySelectorAll('.sidebar a').forEach(link => {
                    link.addEventListener('click', () => {
                        closeMenu();
                    });
                });
            }
            if (typeof $.fn.DataTable !== 'undefined') {
                setTimeout(function() {
                    $.fn.DataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
                }, 200);
            }
        });
        
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
        tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl);
        });
        
        window.redrawDataTables = function() {
            if (typeof $.fn.DataTable !== 'undefined') {
                $.fn.DataTable.tables({ visible: true, api: true }).columns.adjust().responsive.recalc();
            }
        };
    </script>
</body>

</html>