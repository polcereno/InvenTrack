@guest
    @if (request()->routeIs('login') || request()->routeIs('register'))
        @yield('content')
    @else
        <script>
            window.location.href = "{{ url('/') }}";
        </script>
    @endif
@else
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'InventoryPro')</title>
    <link rel="icon" type="image/png" href="{{ asset('InvenTrack.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Styles -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom Styles -->
    <style>
        :root {
            --primary: #4361ee;
            --primary-dark: #3a0ca3;
            --secondary: #7209b7;
            --success: #4cc9f0;
            --warning: #f72585;
            --dark: #2b2d42;
            --light: #f8f9fa;
            --sidebar-width: 260px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Figtree', sans-serif;
            background-color: #f5f7fb;
            overflow-x: hidden;
            margin: 0;
            padding: 0;
            width: 100vw;
            max-width: 100%;
        }

        /* Fix for horizontal scroll */
        html, body {
            overflow-x: hidden;
        }

        /* Auth Layout Styles */
        .auth-layout {
            min-height: 100vh;
            background: linear-gradient(135deg, #f5f7fb 0%, #e0e7ff 100%);
            width: 100vw;
            max-width: 100%;
        }

        /* Fix for registration form spacing */
        .register-card, .login-card {
            width: 100%;
            margin: 0 auto !important;
        }

        /* Sidebar */
        .sidebar {
            width: var(--sidebar-width);
            min-height: 100vh;
            background: linear-gradient(180deg, var(--dark) 0%, #121212 100%);
            color: white;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            transition: transform 0.3s ease;
        }

        .sidebar-brand {
            padding: 1.5rem;
            font-size: 1.5rem;
            font-weight: 700;
            color: white;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }

        .sidebar-brand i {
            color: var(--primary);
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-item {
            padding: 0.75rem 1.5rem;
            display: flex;
            align-items: center;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            transition: all 0.3s;
            border-left: 3px solid transparent;
            margin: 0.25rem 0;
        }

        .sidebar-item:hover {
            color: white;
            background: rgba(255, 255, 255, 0.05);
            border-left-color: var(--primary);
        }

        .sidebar-item.active {
            color: white;
            background: rgba(67, 97, 238, 0.15);
            border-left-color: var(--primary);
        }

        .sidebar-item i {
            width: 24px;
            margin-right: 10px;
            font-size: 1.1rem;
        }

        /* Main Content */
        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            transition: margin-left 0.3s ease;
            width: calc(100vw - var(--sidebar-width));
            overflow-x: hidden;
        }

        /* Topbar */
        .topbar {
            background: white;
            padding: 1rem 2rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
            width: 100%;
        }

        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 12px;
            border: none;
            transition: transform 0.3s, box-shadow 0.3s;
            overflow: hidden;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }

        /* Page Header */
        .page-header {
            padding: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            border-radius: 0 0 20px 20px;
            margin: -1rem -2rem 2rem -2rem;
        }

        /* Inventory Table */
        .inventory-table th {
            background: #f8fafc;
            color: var(--dark);
            font-weight: 600;
            border-top: none;
            padding: 1rem;
        }

        .inventory-table td {
            padding: 1rem;
            vertical-align: middle;
        }

        /* Status Badges */
        .status-badge {
            padding: 0.35rem 1rem;
            border-radius: 20px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .badge-in-stock {
            background: rgba(46, 204, 113, 0.1);
            color: #27ae60;
        }

        .badge-low-stock {
            background: rgba(241, 196, 15, 0.1);
            color: #f39c12;
        }

        .badge-out-of-stock {
            background: rgba(231, 76, 60, 0.1);
            color: #e74c3c;
        }

        /* Buttons */
        .btn-inventory {
            padding: 0.6rem 1.5rem;
            border-radius: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary-inv {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            border: none;
            color: white;
        }

        .btn-primary-inv:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(67, 97, 238, 0.3);
            color: white;
        }

        /* Avatar */
        .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }

        .avatar-lg {
            width: 60px;
            height: 60px;
            font-size: 1.5rem;
        }

        /* Progress Bar */
        .progress-thin {
            height: 6px;
            border-radius: 3px;
        }

        /* Custom Dropdown Styles */
        .profile-dropdown {
            min-width: 280px;
            border: none;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            border-radius: 12px;
            padding: 0;
            overflow: hidden;
        }

        .profile-header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 1.5rem;
            text-align: center;
        }

        .profile-info {
            padding: 1.5rem;
            background: white;
        }

        .profile-info-item {
            display: flex;
            align-items: center;
            padding: 0.5rem 0;
            color: #666;
        }

        .profile-info-item i {
            width: 20px;
            margin-right: 10px;
            color: var(--primary);
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.show {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
                width: 100vw;
            }
            
            .topbar .sidebar-toggle {
                display: block !important;
            }
            
            .profile-dropdown {
                min-width: 250px;
                position: fixed !important;
                top: 70px !important;
                right: 10px !important;
                left: auto !important;
            }
        }

        /* Timeline */
        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline-item {
            position: relative;
            margin-bottom: 20px;
        }

        .timeline-marker {
            position: absolute;
            left: -30px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            border: 3px solid white;
            box-shadow: 0 0 0 3px #f0f0f0;
        }

        .timeline-content {
            background: white;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        /* Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Fix for container width on auth pages */
        .container {
            max-width: 100% !important;
            padding-left: 15px;
            padding-right: 15px;
        }

        /* Remove any extra margins/paddings that cause overflow */
        .row {
            margin-left: 0;
            margin-right: 0;
            width: 100%;
        }

        .col-lg-10, .col-lg-6 {
            padding-left: 15px;
            padding-right: 15px;
        }

        /* User Menu Button */
        .user-menu-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 8px 16px;
            border: 1px solid #e0e0e0;
            border-radius: 50px;
            background: white;
            transition: all 0.3s;
        }

        .user-menu-btn:hover {
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.1);
        }

        .user-menu-btn:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 2px rgba(67, 97, 238, 0.2);
        }

        .user-name {
            font-weight: 500;
            color: var(--dark);
        }

        .user-email {
            font-size: 0.85rem;
            color: #666;
        }
    </style>
</head>
<body>
    @auth
        <!-- Dashboard Layout (Visible when logged in) -->
        <div class="d-flex">
            <!-- Sidebar -->
            <nav class="sidebar">
                <div class="sidebar-brand">
                    <i class="fas fa-cubes me-2"></i>
                    <span>Inven</span>Pro
                </div>
                
                <div class="sidebar-menu">
                    <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                        <i class="fas fa-tachometer-alt"></i>
                        Dashboard
                    </a>
                    <a href="{{ route('inventory.index') }}" class="sidebar-item {{ request()->routeIs('inventory.*') ? 'active' : '' }}">
                        <i class="fas fa-boxes"></i>
                        Inventory
                    </a>
                </div>
            </nav>

            <!-- Main Content -->
            <div class="main-content">
                <!-- Topbar -->
                <div class="topbar d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <button class="btn btn-light sidebar-toggle d-md-none me-3" type="button" 
                                onclick="toggleSidebar()">
                            <i class="fas fa-bars"></i>
                        </button>
                        <h4 class="mb-0">@yield('title', 'Dashboard')</h4>
                    </div>
                    
                    <div class="d-flex align-items-center gap-3">
                       
                        <!-- User Profile Dropdown -->
                        @php
                            $user = Auth::user();
                            $initial = $user->first_name ? strtoupper(substr($user->first_name, 0, 1)) : strtoupper(substr($user->email, 0, 1));
                        @endphp
                        <div class="dropdown">
                            <button class="user-menu-btn dropdown-toggle" type="button" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                <div class="avatar">
                                    {{ $initial }}
                                </div>
                                <div class="text-start d-none d-md-block">
                                    <div class="user-name">{{ $user->first_name ?? $user->email }}</div>
                                    <div class="user-email">{{ $user->email }}</div>
                                </div>
                                <i class="fas fa-chevron-down text-muted ms-2"></i>
                            </button>
                            
                            <div class="dropdown-menu dropdown-menu-end profile-dropdown">
                                <!-- Profile Header -->
                                <div class="profile-header">
                                    <div class="avatar avatar-lg mx-auto mb-3">
                                        {{ $initial }}
                                    </div>
                                    <h5 class="mb-1">{{ $user->first_name ?? $user->email }}</h5>
                                    <p class="mb-0 text-white-50">{{ $user->email }}</p>
                                </div>
                                
                                <!-- Profile Information -->
                                <div class="profile-info">
                                    <div class="profile-info-item">
                                        <i class="fas fa-envelope"></i>
                                        <span>{{ $user->email }}</span>
                                    </div>
                                    
                                    @if($user->phone)
                                    <div class="profile-info-item">
                                        <i class="fas fa-phone"></i>
                                        <span>{{ $user->phone }}</span>
                                    </div>
                                    @endif
                                    
                                    <div class="profile-info-item">
                                        <i class="fas fa-calendar-alt"></i>
                                        <span>Member since {{ $user->created_at->format('M d, Y') }}</span>
                                    </div>
                                    
                                    <hr class="my-3">
                                    
                                    <!-- Menu Items -->                          
                                    
                                    <a href="#" class="dropdown-item d-flex align-items-center py-2" data-bs-toggle="modal" data-bs-target="#accountSettingsModal">
                                        <i class="fas fa-cog me-3 text-primary"></i>
                                        <div>
                                            <div class="fw-500">Account Settings</div>
                                            <small class="text-muted">Manage your account preferences</small>
                                        </div>
                                    </a>
                                    
                                    <hr class="my-3">
                                    
                                    <!-- Logout -->
                                    <div class="px-3">
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-outline-danger w-100">
                                                <i class="fas fa-sign-out-alt me-2"></i> Logout
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Mobile Sidebar (Collapsible) -->
                <div class="collapse d-md-none mobile-sidebar" id="mobileSidebar" style="display: none;">
                    <div class="bg-dark text-white p-3">
                        <a href="{{ route('dashboard') }}" class="d-block py-2 px-3 text-white text-decoration-none rounded mb-2">
                            <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                        </a>
                        <a href="#" class="d-block py-2 px-3 text-white text-decoration-none rounded mb-2">
                            <i class="fas fa-boxes me-2"></i> Inventory
                        </a>
                        <a href="#" class="d-block py-2 px-3 text-white text-decoration-none rounded mb-2">
                            <i class="fas fa-tags me-2"></i> Categories
                        </a>
                    </div>
                </div>

                <!-- Page Content -->
                <main class="p-3 fade-in">
                    @yield('content')
                </main>
            </div>
        </div>
    @else
        <!-- Auth Layout (Visible when NOT logged in) -->
        <div class="auth-layout">
            @yield('content')
        </div>
    @endauth

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    @stack('scripts')
    
    <script>
        // Account Settings Modal Functions
        function togglePassword(inputId, button) {
            const passwordInput = document.getElementById(inputId);
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            
            // Toggle eye icon
            const icon = button.querySelector('i');
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        }

        // Initialize modal when shown
        document.addEventListener('DOMContentLoaded', function() {
            const accountSettingsModal = document.getElementById('accountSettingsModal');
            
            if (accountSettingsModal) {
                accountSettingsModal.addEventListener('shown.bs.modal', function() {
                    // Clear previous messages and errors
                    clearMessages();
                    clearErrors();
                    
                    // Reset forms
                    document.getElementById('profileForm').reset();
                    document.getElementById('passwordForm').reset();
                    
                    // Set initial values for profile form
                    document.getElementById('first_name').value = "{{ Auth::user()->first_name }}";
                    document.getElementById('last_name').value = "{{ Auth::user()->last_name }}";
                    document.getElementById('email').value = "{{ Auth::user()->email }}";
                    document.getElementById('phone').value = "{{ Auth::user()->phone }}";
                });
                
                // Handle Profile Form Submission
                const profileForm = document.getElementById('profileForm');
                if (profileForm) {
                    profileForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const submitBtn = document.getElementById('updateProfileBtn');
                        const originalText = submitBtn.innerHTML;
                        
                        // Show loading state
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Saving...';
                        submitBtn.disabled = true;
                        
                        // Clear previous errors
                        clearErrors();
                        clearMessages();
                        
                        fetch("{{ route('profile.update') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showMessage('success', data.message);
                                
                                // Update user info in topbar after 1.5 seconds
                                setTimeout(() => {
                                    location.reload();
                                }, 1500);
                            } else {
                                // Show validation errors
                                if (data.errors) {
                                    Object.keys(data.errors).forEach(field => {
                                        const input = document.getElementById(field);
                                        const errorDiv = document.getElementById(field + '_error');
                                        if (input && errorDiv) {
                                            input.classList.add('is-invalid');
                                            errorDiv.textContent = data.errors[field][0];
                                        }
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showMessage('danger', 'An error occurred. Please try again.');
                        })
                        .finally(() => {
                            // Reset button state
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        });
                    });
                }
                
                // Handle Password Form Submission
                const passwordForm = document.getElementById('passwordForm');
                if (passwordForm) {
                    passwordForm.addEventListener('submit', function(e) {
                        e.preventDefault();
                        
                        const formData = new FormData(this);
                        const submitBtn = document.getElementById('updatePasswordBtn');
                        const originalText = submitBtn.innerHTML;
                        
                        // Show loading state
                        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Updating...';
                        submitBtn.disabled = true;
                        
                        // Clear previous errors
                        clearErrors();
                        clearMessages();
                        
                        fetch("{{ route('profile.password') }}", {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                'Accept': 'application/json'
                            },
                            body: formData
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showMessage('success', data.message);
                                passwordForm.reset();
                                
                                // Close modal after 1.5 seconds
                                setTimeout(() => {
                                    const modal = bootstrap.Modal.getInstance(accountSettingsModal);
                                    if (modal) {
                                        modal.hide();
                                    }
                                }, 1500);
                            } else {
                                // Show validation errors
                                if (data.errors) {
                                    Object.keys(data.errors).forEach(field => {
                                        const input = document.getElementById(field);
                                        const errorDiv = document.getElementById(field + '_error');
                                        if (input && errorDiv) {
                                            input.classList.add('is-invalid');
                                            errorDiv.textContent = data.errors[field][0];
                                        }
                                    });
                                }
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showMessage('danger', 'An error occurred. Please try again.');
                        })
                        .finally(() => {
                            // Reset button state
                            submitBtn.innerHTML = originalText;
                            submitBtn.disabled = false;
                        });
                    });
                }
            }
            
            // Helper Functions
            function showMessage(type, text) {
                const messageDiv = document.getElementById('profileMessages');
                messageDiv.className = `alert alert-${type} alert-dismissible fade show`;
                messageDiv.innerHTML = `
                    <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-triangle'} me-2"></i>
                    ${text}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                `;
                messageDiv.classList.remove('d-none');
                
                // Auto-hide success messages after 5 seconds
                if (type === 'success') {
                    setTimeout(() => {
                        if (messageDiv.classList.contains('show')) {
                            messageDiv.classList.remove('show');
                            setTimeout(() => {
                                messageDiv.classList.add('d-none');
                            }, 150);
                        }
                    }, 5000);
                }
            }
            
            function clearErrors() {
                // Remove all is-invalid classes
                document.querySelectorAll('.is-invalid').forEach(el => {
                    el.classList.remove('is-invalid');
                });
                
                // Clear all error messages
                document.querySelectorAll('.invalid-feedback').forEach(el => {
                    el.textContent = '';
                });
            }
            
            function clearMessages() {
                const messageDiv = document.getElementById('profileMessages');
                messageDiv.className = 'd-none';
                messageDiv.innerHTML = '';
            }
        });
        // Mobile sidebar toggle
        function toggleSidebar() {
            const sidebar = document.querySelector('.sidebar');
            const mobileSidebar = document.querySelector('.mobile-sidebar');
            
            if (window.innerWidth < 768) {
                // Toggle mobile sidebar
                if (mobileSidebar.style.display === 'block') {
                    mobileSidebar.style.display = 'none';
                } else {
                    mobileSidebar.style.display = 'block';
                }
            } else {
                // Toggle regular sidebar
                sidebar.classList.toggle('show');
                const mainContent = document.querySelector('.main-content');
                if (sidebar.classList.contains('show')) {
                    mainContent.style.marginLeft = '0';
                } else {
                    mainContent.style.marginLeft = '260px';
                }
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            // Initialize Bootstrap tooltips
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
            
            // Initialize Bootstrap popovers
            var popoverTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="popover"]'));
            var popoverList = popoverTriggerList.map(function (popoverTriggerEl) {
                return new bootstrap.Popover(popoverTriggerEl);
            });
            
            // Animate elements on scroll
            function animateOnScroll() {
                const elements = document.querySelectorAll('.stat-card, .card');
                elements.forEach(element => {
                    const position = element.getBoundingClientRect();
                    if (position.top < window.innerHeight - 100) {
                        element.style.opacity = '1';
                        element.style.transform = 'translateY(0)';
                    }
                });
            }
            
            // Set initial styles for animation
            const elements = document.querySelectorAll('.stat-card, .card');
            elements.forEach(element => {
                element.style.opacity = '0';
                element.style.transform = 'translateY(20px)';
                element.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            });
            
            // Trigger animation
            setTimeout(animateOnScroll, 100);
            window.addEventListener('scroll', animateOnScroll);
            
            // Password toggle functionality for login/register pages
            const toggleButtons = document.querySelectorAll('.toggle-password');
            toggleButtons.forEach(button => {
                button.addEventListener('click', function() {
                    const targetId = this.getAttribute('data-target');
                    const passwordInput = document.getElementById(targetId);
                    const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                    passwordInput.setAttribute('type', type);
                    
                    // Toggle eye icon
                    const icon = this.querySelector('i');
                    icon.classList.toggle('fa-eye');
                    icon.classList.toggle('fa-eye-slash');
                });
            });

            // Fix for any overflowing content
            function checkForOverflow() {
                const bodyWidth = document.body.clientWidth;
                const windowWidth = window.innerWidth;
                
                if (bodyWidth > windowWidth) {
                    document.body.style.width = '100%';
                    document.body.style.overflowX = 'hidden';
                }
            }

            // Profile dropdown - auto close on mobile when clicking outside
            const profileDropdownBtn = document.querySelector('.user-menu-btn');
            const profileDropdown = document.querySelector('.profile-dropdown');
            
            if (profileDropdownBtn && profileDropdown) {
                document.addEventListener('click', function(event) {
                    if (!profileDropdownBtn.contains(event.target) && !profileDropdown.contains(event.target)) {
                        if (window.innerWidth < 768) {
                            // On mobile, we might want to auto-close
                            const bsDropdown = bootstrap.Dropdown.getInstance(profileDropdownBtn);
                            if (bsDropdown) {
                                bsDropdown.hide();
                            }
                        }
                    }
                });
            }

            checkForOverflow();
            window.addEventListener('resize', checkForOverflow);
        });
    </script>

    <!-- Account Settings Modal -->
    <div class="modal fade" id="accountSettingsModal" tabindex="-1" aria-labelledby="accountSettingsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="accountSettingsModalLabel">
                        <i class="fas fa-user-cog me-2"></i>Account Settings
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <!-- Success/Error Messages -->
                    <div id="profileMessages" class="d-none"></div>
                    
                    <!-- Tabs -->
                    <ul class="nav nav-tabs mb-4" id="profileTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button" role="tab">
                                <i class="fas fa-user me-2"></i>Profile Information
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="password-tab" data-bs-toggle="tab" data-bs-target="#password" type="button" role="tab">
                                <i class="fas fa-lock me-2"></i>Password & Security
                            </button>
                        </li>
                    </ul>
                    
                    <!-- Tab Content -->
                    <div class="tab-content" id="profileTabsContent">
                        <!-- Profile Information Tab -->
                        <div class="tab-pane fade show active" id="profile" role="tabpanel">
                            <form id="profileForm">
                                @csrf
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="first_name" class="form-label">First Name *</label>
                                        <input type="text" class="form-control" id="first_name" name="first_name" 
                                            value="{{ Auth::user()->first_name }}" required>
                                        <div class="invalid-feedback" id="first_name_error"></div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="last_name" class="form-label">Last Name *</label>
                                        <input type="text" class="form-control" id="last_name" name="last_name" 
                                            value="{{ Auth::user()->last_name }}" required>
                                        <div class="invalid-feedback" id="last_name_error"></div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">Email Address *</label>
                                        <input type="email" class="form-control" id="email" name="email" 
                                            value="{{ Auth::user()->email }}" required>
                                        <div class="invalid-feedback" id="email_error"></div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="phone" class="form-label">Phone Number</label>
                                        <input type="text" class="form-control" id="phone" name="phone" 
                                            value="{{ Auth::user()->phone }}">
                                        <div class="invalid-feedback" id="phone_error"></div>
                                    </div>
                                    
                                    <div class="col-12 mb-3">
                                        <label for="account_created" class="form-label">Account Created</label>
                                        <input type="text" class="form-control" id="account_created" 
                                            value="{{ Auth::user()->created_at->format('F j, Y') }}" readonly disabled>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" id="updateProfileBtn">
                                        <i class="fas fa-save me-2"></i>Save Changes
                                    </button>
                                </div>
                            </form>
                        </div>
                        
                        <!-- Password & Security Tab -->
                        <div class="tab-pane fade" id="password" role="tabpanel">
                            <form id="passwordForm">
                                @csrf
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Ensure your account is using a long, random password to stay secure.
                                </div>
                                
                                <div class="mb-3">
                                    <label for="current_password" class="form-label">Current Password *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="current_password" name="current_password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('current_password', this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" id="current_password_error"></div>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="new_password" class="form-label">New Password *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password" name="new_password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password', this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" id="new_password_error"></div>
                                    <small class="text-muted">Minimum 8 characters with letters and numbers</small>
                                </div>
                                
                                <div class="mb-3">
                                    <label for="new_password_confirmation" class="form-label">Confirm New Password *</label>
                                    <div class="input-group">
                                        <input type="password" class="form-control" id="new_password_confirmation" name="new_password_confirmation" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePassword('new_password_confirmation', this)">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </div>
                                    <div class="invalid-feedback" id="new_password_confirmation_error"></div>
                                </div>
                                
                                <div class="d-flex justify-content-end">
                                    <button type="button" class="btn btn-secondary me-2" data-bs-dismiss="modal">Cancel</button>
                                    <button type="submit" class="btn btn-primary" id="updatePasswordBtn">
                                        <i class="fas fa-key me-2"></i>Update Password
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
@endguest