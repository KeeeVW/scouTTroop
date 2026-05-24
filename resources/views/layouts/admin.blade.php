<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Wadi El Nile Scouts</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <style>
        :root {
            --admin-primary: #2c3e50;
            --admin-secondary: #34495e;
            --admin-accent: #3498db;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
        }
        
        body {
            background-color: #f5f7fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .admin-sidebar {
            background-color: var(--admin-primary);
            min-height: 100vh;
            padding: 1.5rem 0;
            position: sticky;
            top: 0;
            overflow-y: auto;
        }
        
        .admin-sidebar .position-sticky {
            top: 0;
        }

        .admin-sidebar .text-center {
            padding-bottom: 1.5rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            margin-bottom: 1.5rem;
        }

        .admin-sidebar .text-center img {
            filter: brightness(1.1);
        }
        
        .admin-sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 0.75rem 1.25rem;
            margin: 0.3rem 0.5rem;
            border-radius: 6px;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .admin-sidebar .nav-link:hover {
            background-color: var(--admin-secondary);
            color: #fff;
            padding-left: 1.5rem;
        }
        
        .admin-sidebar .nav-link.active {
            background-color: var(--admin-accent);
            color: #fff;
        }
        
        .admin-sidebar .nav-item:last-child {
            margin-top: auto;
            padding-top: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .admin-sidebar .nav-item:last-child .nav-link {
            margin-bottom: 0;
        }
        
        .admin-content {
            padding: 1.5rem;
            min-height: 100vh;
            background-color: #f5f7fa;
        }
        
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
            border: none;
            transition: all 0.3s ease;
            margin-bottom: 1rem;
        }
        
        .card:hover {
            box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.1);
        }
        
        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 1.25rem;
        }

        .card-header h5,
        .card-header h4 {
            margin: 0;
            color: #2c3e50;
        }
        
        .card-body {
            padding: 1.5rem;
        }

        .alert {
            border-radius: 6px;
            border: none;
            margin-bottom: 1.5rem;
        }

        h1 {
            color: #2c3e50;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        h2, h3 {
            color: #2c3e50;
            font-weight: 600;
        }

        .text-muted {
            color: #6c757d !important;
        }

        .btn-group.flex-wrap {
            flex-wrap: wrap;
        }

        .btn-group.flex-wrap .btn {
            border-radius: 6px;
            margin-bottom: 0.5rem;
        }

        table.table {
            margin-bottom: 0;
        }

        table.table thead th {
            border-top: none;
            font-weight: 600;
            color: #2c3e50;
            background-color: #f8f9fa;
            padding: 1rem;
        }

        table.table tbody td {
            vertical-align: middle;
            padding: 1rem;
        }

        table.table tbody tr:hover {
            background-color: #f8f9fa;
        }

        .badge {
            padding: 0.5rem 0.75rem;
            font-weight: 500;
            border-radius: 4px;
        }

        /* Sidebar Toggle Button - Mobile */
        .admin-toggle-btn {
            display: none;
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1100;
            background: var(--admin-primary);
            color: #fff;
            border: none;
            border-radius: 6px;
            padding: 0.5rem 0.75rem;
            font-size: 1.2rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .admin-sidebar {
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 250px;
                z-index: 1050;
                transform: translateX(-100%);
                transition: transform 0.3s ease;
                overflow-y: auto;
            }

            .admin-sidebar.show {
                transform: translateX(0);
                box-shadow: 2px 0 8px rgba(0, 0, 0, 0.2);
            }

            .admin-toggle-btn {
                display: block;
            }

            .admin-content {
                margin-left: 0;
                padding-top: 60px;
            }

            .col-md-9 {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }

            .col-md-6 {
                flex: 0 0 100% !important;
                max-width: 100% !important;
            }
        }

        @media (max-width: 576px) {
            .admin-content {
                padding: 1rem;
            }

            .card-body {
                padding: 1rem;
            }

            .card-header {
                padding: 1rem;
            }

            h1 {
                font-size: 1.5rem;
            }

            .table {
                font-size: 0.9rem;
            }

            .btn-sm {
                padding: 0.4rem 0.6rem;
                font-size: 0.85rem;
            }

            .alert {
                font-size: 0.9rem;
                padding: 0.75rem 1rem;
            }
        }

        /* Utility Classes */
        .action-icon {
            font-size: 1rem;
            margin: 0 0.25rem;
        }

        .bg-opacity-10 {
            opacity: 0.1;
        }

        .shadow-sm {
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075) !important;
        }

        .gap-2 {
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="row no-gutters">
            <!-- Sidebar -->
            <div class="col-lg-2 admin-sidebar">
                <div class="position-sticky" style="top: 0;">
                    <div class="text-center mb-4">
                        <img src="{{ asset('images/scout-logo.png') }}" alt="Scout Logo" class="img-fluid" style="max-width: 140px;">
                        <h5 class="text-white mt-3 mb-0">Admin Panel</h5>
                    </div>
                    
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" 
                               href="{{ route('admin.users') }}">
                                <i class="fas fa-users me-2"></i>User Management
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.reports*') ? 'active' : '' }}" 
                               href="{{ route('admin.reports') }}">
                                <i class="fas fa-chart-bar me-2"></i>Reports
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.scout.*') ? 'active' : '' }}" 
                               href="{{ route('admin.scout.uniform') }}">
                                <i class="fas fa-clipboard me-2"></i>Scout Data
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.settings*') ? 'active' : '' }}" 
                               href="{{ route('admin.settings') }}">
                                <i class="fas fa-cog me-2"></i>Settings
                            </a>
                        </li>
                        <li class="nav-item mt-4 pt-3 border-top" style="border-top: 1px solid rgba(255, 255, 255, 0.1);">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="nav-link border-0 bg-transparent text-white w-100 text-start">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-lg-10 admin-content">
                <button class="admin-toggle-btn" id="sidebarToggle" title="Toggle Sidebar">
                    <i class="fas fa-bars"></i>
                </button>

                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Additional Scripts -->
    @stack('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const toggleBtn = document.getElementById('sidebarToggle');
        const sidebar = document.querySelector('.admin-sidebar');
        
        if (toggleBtn && sidebar) {
            toggleBtn.addEventListener('click', function(e) {
                e.preventDefault();
                sidebar.classList.toggle('show');
            });

            // Close sidebar when clicking on a link (mobile)
            const navLinks = sidebar.querySelectorAll('.nav-link');
            navLinks.forEach(link => {
                link.addEventListener('click', function() {
                    if (window.innerWidth <= 768) {
                        sidebar.classList.remove('show');
                    }
                });
            });

            // Close sidebar when clicking outside (mobile)
            document.addEventListener('click', function(e) {
                if (window.innerWidth <= 768 && 
                    !sidebar.contains(e.target) && 
                    !toggleBtn.contains(e.target) &&
                    sidebar.classList.contains('show')) {
                    sidebar.classList.remove('show');
                }
            });
        }
    });
    </script>
</body>
</html>