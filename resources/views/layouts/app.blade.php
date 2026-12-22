<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masjid Al-Ikhlas</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <script>
        if (localStorage.getItem('darkMode') === 'true' || (!localStorage.getItem('darkMode') && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</head>
<body class="bg-gray-100">
    <!-- Navbar -->
    <nav class="bg-green-600 text-white shadow-lg">
        <div class="container mx-auto px-4 py-3">
            <div class="flex justify-between items-center">
                <!-- Logo and Title (Left Side) -->
                <div class="flex items-center space-x-4">
                    <i class="fas fa-mosque text-2xl"></i>
                    <span class="text-xl font-semibold">Management Masjid</span>
                </div>

                <!-- Menu Items (Right Side) -->
                <div class="flex items-center ml-auto"> <!-- ml-auto pushes everything to right -->
                    <!-- Desktop Menu -->
                    <div class="hidden md:flex items-center space-x-4"> <!-- Reduced space-x -->
                        <a href="/" class="hover:text-green-200 px-3 py-1">
                            <i class="fas fa-home mr-1"></i> Beranda
                        </a>
                        <a href="/laporan-keuangan" class="hover:text-green-200 px-3 py-1">
                            <i class="fas fa-file-invoice-dollar mr-1"></i> Laporan Keuangan
                        </a>
                        <a href="/list-barang" class="hover:text-green-200 px-3 py-1">
                            <i class="fas fa-boxes mr-1"></i> List Barang
                        </a>
                        <a href="{{ route('public.masjid.index') }}">
                            Cari Masjid
                        </a>
                        
                        <!-- Admin Dropdown -->
                        <div class="relative group ml-4">
                            <div class="w-8 h-8 rounded-full bg-green-700 flex items-center justify-center cursor-pointer">
                                <a href="/admin" class="hover:text-green-200 px-3 py-1">
                                    <i class="fas fa-user"></i>
                                </a>
                            </div>
                        </div>
                    </div>

                    <!-- Mobile Menu Button -->
                    <div class="md:hidden flex items-center space-x-4">

                        <!-- Hamburger Menu -->
                        <button class="mobile-menu-button">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Mobile Menu Content -->
    <div class="mobile-menu hidden md:hidden bg-green-700">
        <div class="container mx-auto px-4 py-2 flex flex-col space-y-2">
            <a href="/" class="text-white hover:bg-green-600 px-3 py-2 rounded">
                <i class="fas fa-home mr-2"></i> Beranda
            </a>
            <a href="/laporan-keuangan" class="text-white hover:bg-green-600 px-3 py-2 rounded">
                <i class="fas fa-file-invoice-dollar mr-1"></i> Laporan Keuangan
            </a>
            <a href="/list-barang" class="text-white hover:bg-green-600 px-3 py-2 rounded">
                <i class="fas fa-boxes mr-1"></i> List Barang
            </a>
            <a href="/admin" class="text-white hover:bg-green-600 px-3 py-2 rounded">
                <i class="fas fa-user-shield mr-1"></i> Admin
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <main class="container mx-auto px-4 py-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-800 text-white py-4">
        <div class="container mx-auto px-4 text-center">
            <p>&copy; {{ date('Y') }} </p>
        </div>
    </footer>

    <!-- Scripts -->
    <script>
        // Mobile Menu Toggle
        const mobileMenuButton = document.querySelector('.mobile-menu-button');
        const mobileMenu = document.querySelector('.mobile-menu');
        mobileMenuButton.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Admin Mobile Menu Toggle
        const adminMobile = document.getElementById('admin-mobile');
        const mobileAdminMenu = document.getElementById('mobile-admin-menu');
        adminMobile.addEventListener('click', (e) => {
            e.stopPropagation();
            mobileAdminMenu.classList.toggle('hidden');
        });

        // Close menus when clicking outside
        document.addEventListener('click', (e) => {
            if (!adminMobile.contains(e.target)) {
                mobileAdminMenu.classList.add('hidden');
            }
            if (!mobileMenuButton.contains(e.target)) {
                mobileMenu.classList.add('hidden');
            }
        });
    </script>
</body>
</html>