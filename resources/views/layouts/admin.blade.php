<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>لوحة تحكم متجر الملابس</title>

    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    {{-- <!-- Add Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Add Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

     --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="//unpkg.com/alpinejs" defer></script>

    <style>
        [dir="rtl"] .rotate-180 {
            transform: rotate(180deg);
        }

        .sidebar {
            transition: all 0.3s ease;
        }

        .sidebar-mini {
            width: 70px;
        }

        .sidebar-mini .sidebar-text,
        .sidebar-mini .logo-text {
            display: none;
        }

        .sidebar-mini .sidebar-item {
            justify-content: center;
        }

        .sidebar-mini .sidebar-icon {
            margin-left: 0;
            margin-right: 0;
        }
    </style>
</head>
@stack('scripts')

<body class="bg-gray-100 font-tajawal">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar bg-gray-800 text-white w-64 min-h-screen flex flex-col">
            <div class="p-4 border-b border-gray-700">
                <div class="flex items-center">
                    <i class="fas fa-tshirt text-2xl text-blue-400"></i>
                    <span class="logo-text text-xl font-bold mr-2">متجر الملابس</span>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto">
                <nav class="mt-5">
                    <a href="{{ route('admin.dashboard') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-tachometer-alt mr-3"></i>
                        <span class="sidebar-text">لوحة التحكم</span>
                    </a>

                    <a href="{{ route('admin.users.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-users-cog mr-3"></i>
                        <span class="sidebar-text">الـمستخدمين</span>
                    </a>
                    <a href="{{ route('admin.products.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.products.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-tshirt mr-3"></i>
                        <span class="sidebar-text">المنتجات</span>
                    </a>

                    <a href="{{ route('admin.categories.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.categories.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-list mr-3"></i>
                        <span class="sidebar-text">الفئات</span>
                    </a>

                    <a href="{{ route('admin.brands.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.brands.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-tags mr-3"></i>
                        <span class="sidebar-text">العلامات التجارية</span>
                    </a>

                    <a href="{{ route('admin.sizes.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.sizes.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-ruler mr-3"></i>
                        <span class="sidebar-text">المقاسات</span>
                    </a>

                    <a href="{{ route('admin.colors.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.colors.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-palette mr-3"></i>
                        <span class="sidebar-text">الألوان</span>
                    </a>

                    <a href="{{ route('admin.suppliers.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.suppliers.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-truck mr-3"></i>
                        <span class="sidebar-text">الموردين</span>
                    </a>

                    <a href="{{ route('admin.roles.index') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.roles.*') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-user-shield mr-3"></i>
                        <span class="sidebar-text">الادوار</span>
                    </a>

                    <a href="{{ route('admin.stock.overview') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.stock.overview') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-boxes mr-3"></i>
                        <span class="sidebar-text">المخزون</span>
                    </a>

                    <a href="{{ route('admin.supplier.performance') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.supplier.performance') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-chart-line mr-3"></i>
                        <span class="sidebar-text">أداء الموردين</span>
                    </a>

                    <a href="{{ route('admin.product.status') }}"
                        class="sidebar-item flex items-center px-4 py-3 text-gray-300 hover:bg-gray-700 {{ request()->routeIs('admin.product.status') ? 'bg-gray-700' : '' }}">
                        <i class="sidebar-icon fas fa-info-circle mr-3"></i>
                        <span class="sidebar-text">حالة المنتجات</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-700">
                <button id="toggleSidebar"
                    class="w-full flex items-center justify-center text-gray-400 hover:text-white">
                    <i class="fas fa-chevron-right"></i>
                </button>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Topbar -->
            <header class="bg-white shadow-sm">
                <div class="flex justify-between items-center px-6 py-4">
                    <div class="flex items-center">
                        <button id="mobileMenuButton" class="md:hidden text-gray-600 mr-3">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <h1 class="text-xl font-semibold text-gray-800">@yield('title')</h1>
                    </div>

                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button id="notificationButton" class="text-gray-600 hover:text-gray-900">
                                <i class="fas fa-bell text-xl"></i>
                                <span class="absolute top-0 right-0 w-3 h-3 bg-red-500 rounded-full"></span>
                            </button>
                        </div>
                        <div class="relative" x-data="{ open: false }">
                            <!-- Trigger -->
                            <button @click="open = !open"
                                class="flex items-center text-sm font-medium text-gray-700 cursor-pointer focus:outline-none">
                                <span>{{ auth()->user()->first_name }} {{ auth()->user()->last_name }}</span>
                                <i class="fas fa-chevron-down ml-1"></i>
                            </button>

                            <!-- Menu -->
                            <div x-show="open" x-transition @click.away="open = false"
                                class="absolute top-full mt-2 left-0 w-48 bg-white rounded shadow border z-50">
                                <!-- use right-0 instead of left-0 if you want the other edge aligned -->
                                <a href="{{ route('profile.show') }}"
                                    class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                    <i class="fas fa-user mr-2"></i> الملف الشخصي
                                </a>

                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit"
                                        class="w-full text-right block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">
                                        <i class="fas fa-sign-out-alt mr-2"></i> تسجيل الخروج
                                    </button>
                                </form>
                            </div>
                        </div>


                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                @if (session('success'))
                    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative"
                        role="alert">
                        <span class="block sm:inline">{{ session('success') }}</span>
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-6 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                        role="alert">
                        <span class="block sm:inline">{{ session('error') }}</span>
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <script>
        // Toggle sidebar on mobile
        document.getElementById('mobileMenuButton').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('hidden');
            document.getElementById('sidebar').classList.toggle('md:flex');
        });

        // Toggle mini sidebar
        document.getElementById('toggleSidebar').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-mini');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const mobileMenuButton = document.getElementById('mobileMenuButton');

            if (window.innerWidth < 768 &&
                !sidebar.contains(event.target) &&
                event.target !== mobileMenuButton) {
                sidebar.classList.add('hidden');
            }
        });
    </script>
   
    @stack('scripts')
</body>

</html>
