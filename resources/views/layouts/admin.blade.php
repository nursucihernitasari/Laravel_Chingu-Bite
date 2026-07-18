{{-- resources/views/layouts/admin.blade.php --}}
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Dashboard - Chingu Bite')</title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- DataTables -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Select2 -->
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
    <!-- Date Range Picker -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css">
    
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #4e73df;
            --primary-dark: #224abe;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
            --dark-color: #5a5c69;
            --light-color: #f8f9fc;
        }
        
        body {
            background-color: var(--light-color);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 0.9rem;
        }
        
        #wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        /* Sidebar */
        #sidebar-wrapper {
            min-width: 250px;
            max-width: 250px;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            color: white;
            transition: all 0.3s;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        
        .sidebar-heading {
            padding: 1.5rem;
            background: rgba(0,0,0,0.1);
            font-size: 1.2rem;
            font-weight: 700;
        }
        
        .list-group-item {
            border: none;
            padding: 0.75rem 1.5rem;
            background: transparent;
            color: rgba(255,255,255,0.8);
            border-left: 4px solid transparent;
            transition: all 0.3s;
            text-decoration: none;
            cursor: pointer;
        }
        
        .list-group-item:hover,
        .list-group-item.active {
            background: rgba(255,255,255,0.1);
            color: white;
            border-left-color: var(--warning-color);
        }
        
        .list-group-item i {
            width: 20px;
            margin-right: 10px;
            text-align: center;
        }
        
        .dropdown-toggle::after {
            float: right;
            margin-top: 0.5rem;
        }
        
        /* Topbar */
        #topbar-wrapper {
            width: 100%;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            z-index: 999;
            position: sticky;
            top: 0;
        }
        
        .user-dropdown img {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        
        /* Main Content */
        #page-content-wrapper {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
        }
        
        #content-wrapper {
            width: 100%;
            padding: 20px;
            overflow-x: auto;
            flex: 1;
        }
        
        /* Cards */
        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.05);
            margin-bottom: 1.5rem;
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .card-header {
            background: white;
            border-bottom: 1px solid #e3e6f0;
            font-weight: 600;
            padding: 1rem 1.25rem;
        }
        
        .card-body {
            padding: 1.25rem;
        }
        
        /* Tables */
        .table {
            border-radius: 8px;
            overflow: hidden;
            margin-bottom: 0;
        }
        
        .table thead th {
            background: #f8f9fc;
            border-bottom: 2px solid #e3e6f0;
            font-weight: 600;
            color: var(--dark-color);
            padding: 0.75rem 1rem;
            white-space: nowrap;
        }
        
        /* Animation */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .fade-in {
            animation: fadeIn 0.3s ease-in-out;
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            #sidebar-wrapper {
                margin-left: -250px;
                position: fixed;
                height: 100vh;
                overflow-y: auto;
            }
            
            #sidebar-wrapper.toggled {
                margin-left: 0;
            }
            
            #content-wrapper {
                padding: 15px;
            }
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div id="wrapper">
        <!-- Sidebar -->
        <div id="sidebar-wrapper" class="d-flex flex-column">
            <div class="sidebar-heading d-flex align-items-center">
                <i class="fas fa-crown fa-2x me-2"></i>
                <span>Chingu Bite<br><small class="fs-6 fw-normal">Admin Panel</small></span>
            </div>
            
            <div class="list-group list-group-flush flex-grow-1">
                <!-- Dashboard -->
                <a href="{{ url('admin/dashboard') }}" 
                   class="list-group-item list-group-item-action {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-tachometer-alt"></i>
                    Dashboard
                </a>
                
                <!-- Payment Methods -->
                <a href="{{ url('admin/payment-methods/index') }}" 
                   class="list-group-item list-group-item-action {{ request()->routeIs('admin.payment-methods.*') ? 'active' : '' }}">
                    <i class="fas fa-credit-card"></i>
                    Payment Methods
                </a>
                
                <!-- Menu Management -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/menu*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-utensils"></i>
                        Menu Management
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.menu.index') ? 'active' : '' }}" 
                           href="{{ url('admin/menu/index') }}">
                            <i class="fas fa-list me-2"></i>All Menu Items
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.menu.create') ? 'active' : '' }}" 
                           href="{{ url('admin/menu/create') }}">
                            <i class="fas fa-plus me-2"></i>Add New Menu
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-tags me-2"></i>Categories (Coming Soon)
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-star me-2"></i>Special Menu (Coming Soon)
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-fire me-2"></i>Best Sellers (Coming Soon)
                        </a>
                    </div>
                </div>
                
                <!-- Promotions -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/promos*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-tag"></i>
                        Promotions
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.promos.index') ? 'active' : '' }}" 
                           href="{{ url('admin/promos/index') }}">
                            <i class="fas fa-list me-2"></i>All Promotions
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.promos.create') ? 'active' : '' }}" 
                           href="{{ url('admin/promos/create') }}">
                            <i class="fas fa-plus me-2"></i>Create Promotion
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.promos.active') ? 'active' : '' }}" 
                           href="{{ url('admin/promos/active') }}">
                            <i class="fas fa-play-circle me-2"></i>Active Promos
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.promos.expired') ? 'active' : '' }}" 
                           href="{{ url('admin/promos/expired') }}">
                            <i class="fas fa-stop-circle me-2"></i>Expired Promos
                        </a>
                    </div>
                </div>
                
                <!-- Career Management -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/careers*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-briefcase"></i>
                        Careers
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.careers.index') ? 'active' : '' }}" 
                           href="{{ url('admin/careers/index') }}">
                            <i class="fas fa-list me-2"></i>Job Postings
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.careers.create') ? 'active' : '' }}" 
                           href="{{ url('admin/careers/create') }}">
                            <i class="fas fa-plus me-2"></i>Create Job Posting
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.career-applications.index') ? 'active' : '' }}" 
                           href="{{ url('admin/career-applications/index') }}">
                            <i class="fas fa-file-alt me-2"></i>Applications
                            @if($newApplicationsCount ?? 0 > 0)
                                <span class="badge bg-danger float-end">{{ $newApplicationsCount }}</span>
                            @endif
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.career-applications.reviewed') ? 'active' : '' }}" 
                           href="{{ url('admin/career-applications/reviewed') }}">
                            <i class="fas fa-check me-2"></i>Reviewed
                        </a>
                    </div>
                </div>
                
                <!-- Users Management -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/users*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-users"></i>
                        Users
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.users.index') ? 'active' : '' }}" 
                           href="{{ url('admin/users/index') }}">
                            <i class="fas fa-users me-2"></i>All Users
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.customers.index') ? 'active' : '' }}" 
                           href="{{ url('admin/customers/index') }}">
                            <i class="fas fa-user-friends me-2"></i>Customers
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.employees.index') ? 'active' : '' }}" 
                           href="{{ url('admin/employees/index') }}">
                            <i class="fas fa-user-tie me-2"></i>Employees
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.users.create') ? 'active' : '' }}" 
                           href="{{ url('admin/users/create') }}">
                            <i class="fas fa-user-plus me-2"></i>Add New User
                        </a>
                    </div>
                </div>
                
                <!-- Reports Dropdown -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/reports*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-chart-bar"></i>
                        Reports
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.reports.sales') ? 'active' : '' }}" 
                           href="{{ url('admin/reports/sales') }}">
                            <i class="fas fa-chart-line me-2"></i>Sales Reports
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.reports.finance') ? 'active' : '' }}" 
                           href="{{ url('admin/reports/finance') }}">
                            <i class="fas fa-money-bill-wave me-2"></i>Finance Reports
                        </a>
                        <a class="dropdown-item {{ request()->routeIs('admin.reports.performance') ? 'active' : '' }}" 
                           href="{{ url('admin/reports/performance') }}">
                            <i class="fas fa-chart-pie me-2"></i>Employee Performance
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-boxes me-2"></i>Inventory Reports (Coming Soon)
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-user-chart me-2"></i>Customer Analytics (Coming Soon)
                        </a>
                    </div>
                </div>

                <!-- System Settings Dropdown -->
                <div class="dropdown">
                    <a class="list-group-item list-group-item-action dropdown-toggle {{ request()->is('admin/settings*') ? 'active' : '' }}" 
                       data-bs-toggle="dropdown" href="#">
                        <i class="fas fa-cog"></i>
                        System Settings
                    </a>
                    <div class="dropdown-menu">
                        <a class="dropdown-item {{ request()->routeIs('admin.settings.index') ? 'active' : '' }}" 
                           href="{{ url('admin/settings/index') }}">
                            <i class="fas fa-sliders-h me-2"></i>General Settings
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-clock me-2"></i>Operational Hours (Coming Soon)
                        </a>
                        <a class="dropdown-item" href="#">
                            <i class="fas fa-percentage me-2"></i>Tax & Fees (Coming Soon)
                        </a>
                    </div>
                </div>
            </div>
            
            <!-- Sidebar Footer -->
            <div class="sidebar-footer p-3 border-top">
                <div class="d-flex align-items-center">
                    <div class="flex-grow-1">
                        <small class="text-light">{{ Auth::user()->name ?? 'Admin' }}</small>
                        <div class="small text-white-50">{{ Auth::user()->email ?? 'admin@chingubite.com' }}</div>
                        <div class="small text-white-50">
                            <i class="fas fa-user-shield me-1"></i> {{ ucfirst(Auth::user()->role ?? 'admin') }}
                        </div>
                    </div>
                    <div class="dropdown">
                        <button class="btn btn-sm btn-outline-light dropdown-toggle" 
                                type="button" data-bs-toggle="dropdown">
                            <i class="fas fa-cog"></i>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end">
                            <a class="dropdown-item" href="{{ url('admin/profile') }}">
                                <i class="fas fa-user-cog me-2"></i>My Profile
                            </a>
                            <a class="dropdown-item" href="{{ url('admin/settings/general') }}">
                                <i class="fas fa-sliders-h me-2"></i>Settings
                            </a>
                            <div class="dropdown-divider"></div>
                            <form method="POST" action="{{ url('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">
                                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Topbar -->
            <nav id="topbar-wrapper" class="navbar navbar-expand-lg">
                <div class="container-fluid">
                    <button class="btn btn-outline-secondary" id="sidebarToggle">
                        <i class="fas fa-bars"></i>
                    </button>
                    
                    <!-- Breadcrumb -->
                    <nav aria-label="breadcrumb" class="ms-3">
                        <ol class="breadcrumb mb-0">
                            <li class="breadcrumb-item"><a href="{{ url('admin/dashboard') }}">Dashboard</a></li>
                            @yield('breadcrumb')
                        </ol>
                    </nav>
                    
                    <!-- Topbar Right -->
                    <div class="d-flex align-items-center ms-auto">
                        <!-- Quick Stats -->
                        <div class="d-none d-md-flex me-3">
                            <div class="text-end">
                                <div class="small text-muted">Today's Sales</div>
                                <div class="fw-bold text-success">Rp {{ number_format($todaySales ?? 0, 0, ',', '.') }}</div>
                            </div>
                        </div>
                        
                        <!-- Notifications -->
                        <div class="dropdown me-3">
                            <button class="btn btn-outline-secondary position-relative" 
                                    type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-bell"></i>
                                @if($notificationCount ?? 0 > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                        {{ $notificationCount > 9 ? '9+' : $notificationCount }}
                                    </span>
                                @endif
                            </button>
                            <div class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                                <h6 class="dropdown-header">Notifications</h6>
                                
                                @forelse($notifications ?? [] as $notification)
                                    <a class="dropdown-item" href="{{ $notification['link'] ?? '#' }}">
                                        <div class="d-flex">
                                            <div class="flex-shrink-0">
                                                <i class="fas {{ $notification['icon'] ?? 'fa-bell' }} {{ $notification['color'] ?? 'text-primary' }}"></i>
                                            </div>
                                            <div class="flex-grow-1 ms-3">
                                                <div class="small">{{ $notification['title'] }}</div>
                                                <small class="text-muted">{{ $notification['time'] }}</small>
                                            </div>
                                        </div>
                                    </a>
                                @empty
                                    <div class="dropdown-item text-center text-muted py-3">
                                        <i class="fas fa-bell-slash fa-2x mb-2"></i>
                                        <div>No new notifications</div>
                                    </div>
                                @endforelse
                                
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item text-center" href="{{ url('admin/notifications') }}">
                                    View all notifications
                                </a>
                            </div>
                        </div>
                        
                        <!-- User Menu -->
                        <div class="user-dropdown dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle d-flex align-items-center" 
                                    type="button" data-bs-toggle="dropdown">
                                <img src="{{ Auth::user()->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode(Auth::user()->name ?? 'Admin') . '&background=4e73df&color=fff' }}" 
                                     alt="{{ Auth::user()->name ?? 'Admin' }}" 
                                     class="me-2 rounded-circle" 
                                     style="width: 32px; height: 32px;">
                                <span class="d-none d-md-inline">{{ Auth::user()->name ?? 'Admin' }}</span>
                            </button>
                            <div class="dropdown-menu dropdown-menu-end">
                                <div class="dropdown-header">
                                    <div class="fw-bold">{{ Auth::user()->name ?? 'Admin' }}</div>
                                    <small class="text-muted">{{ Auth::user()->email ?? 'admin@chingubite.com' }}</small>
                                </div>
                                <div class="dropdown-divider"></div>
                                <a class="dropdown-item" href="{{ url('admin/profile') }}">
                                    <i class="fas fa-user-cog me-2"></i>Profile Settings
                                </a>
                                <a class="dropdown-item" href="{{ url('admin/settings/general') }}">
                                    <i class="fas fa-cog me-2"></i>System Settings
                                </a>
                                <div class="dropdown-divider"></div>
                                <form method="POST" action="{{ url('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>
            
            <!-- Main Content -->
            <div id="content-wrapper" class="fade-in">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('warning'))
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i> {{ session('warning') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Page Title -->
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="h3 mb-0 text-gray-800">
                            <i class="fas @yield('icon', 'fa-tachometer-alt') me-2"></i>
                            @yield('page_title', 'Dashboard')
                        </h1>
                        <p class="text-muted mb-0">@yield('page_description', 'Admin dashboard overview')</p>
                    </div>
                    
                    <div class="d-flex">
                        @yield('page_actions')
                        
                        <!-- Date Range Selector -->
                        @hasSection('date_range_selector')
                            <div class="ms-2">
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-calendar"></i></span>
                                    <input type="text" class="form-control date-range-picker" 
                                           id="dateRange" placeholder="Select date range">
                                </div>
                            </div>
                        @endif
                        
                        <!-- Print Button -->
                        @hasSection('print_button')
                            <button class="btn btn-outline-secondary ms-2" onclick="window.print()">
                                <i class="fas fa-print me-1"></i> Print
                            </button>
                        @endif
                        
                        <!-- Export Button -->
                        @hasSection('export_button')
                            <div class="dropdown ms-2">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" 
                                        data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-1"></i> Export
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item" href="#" onclick="exportData('csv')">
                                        <i class="fas fa-file-csv me-2"></i> CSV
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="exportData('excel')">
                                        <i class="fas fa-file-excel me-2"></i> Excel
                                    </a>
                                    <a class="dropdown-item" href="#" onclick="exportData('pdf')">
                                        <i class="fas fa-file-pdf me-2"></i> PDF
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
                
                <!-- Page Content -->
                @yield('content')
                
                <!-- Footer -->
                <footer class="mt-5 pt-3 border-top">
                    <div class="row">
                        <div class="col-md-6">
                            <p class="text-muted small mb-0">
                                &copy; {{ date('Y') }} Chingu Bite. All rights reserved.
                            </p>
                        </div>
                        <div class="col-md-6 text-end">
                            <p class="text-muted small mb-0">
                                <i class="fas fa-clock me-1"></i> 
                                <span class="current-time">{{ now()->format('l, F d, Y H:i:s') }}</span>
                            </p>
                        </div>
                    </div>
                </footer>
            </div>
        </div>
    </div>
    
    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <!-- Select2 -->
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <!-- Date Range Picker -->
    <script src="https://cdn.jsdelivr.net/npm/moment@2.29.4/min/moment.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    
    <!-- Custom Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Toggle sidebar
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebarWrapper = document.getElementById('sidebar-wrapper');
            
            if (sidebarToggle && sidebarWrapper) {
                sidebarToggle.addEventListener('click', function() {
                    sidebarWrapper.classList.toggle('toggled');
                });
            }
            
            // Initialize DataTables
            $('.data-table').DataTable({
                pageLength: 25,
                responsive: true,
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Search...",
                    paginate: {
                        previous: "<i class='fas fa-chevron-left'></i>",
                        next: "<i class='fas fa-chevron-right'></i>"
                    }
                },
                dom: '<"row"<"col-md-6"l><"col-md-6"f>>rt<"row"<"col-md-6"i><"col-md-6"p>>',
                drawCallback: function() {
                    $('.dataTables_paginate .pagination').addClass('pagination-sm');
                }
            });
            
            // Initialize Select2
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });
            
            // Auto-hide alerts after 5 seconds
            setTimeout(() => {
                document.querySelectorAll('.alert').forEach(alert => {
                    const bsAlert = new bootstrap.Alert(alert);
                    bsAlert.close();
                });
            }, 5000);
            
            // Update time every second
            function updateTime() {
                const now = new Date();
                const options = { 
                    weekday: 'long', 
                    year: 'numeric', 
                    month: 'long', 
                    day: 'numeric',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit'
                };
                const timeElements = document.querySelectorAll('.current-time');
                timeElements.forEach(el => {
                    el.textContent = now.toLocaleDateString('en-US', options);
                });
            }
            
            updateTime();
            setInterval(updateTime, 1000);
        });
    </script>
    
    @stack('scripts')
</body>
</html>