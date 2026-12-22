<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <title>
        @yield('title', 'SIMAK-Masjid')
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, Helvetica, sans-serif;
            background: #f5f7f5;
            color: #27352d;
        }

        a {
            color: inherit;
            text-decoration: none;
        }

        .navbar {
            background: #14532d;
            color: white;
            padding: 17px 6%;
        }

        .navbar-inner {
            max-width: 1200px;
            margin: auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
        }

        .brand small {
            display: block;
            font-size: 11px;
            font-weight: normal;
            opacity: .8;
            margin-top: 4px;
        }

        .nav-links {
            display: flex;
            gap: 22px;
            flex-wrap: wrap;
            font-size: 14px;
        }

        .nav-links a:hover {
            color: #bbf7d0;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 35px auto;
            min-height: 60vh;
        }

        .hero {
            background: linear-gradient(120deg, #14532d, #15803d);
            color: white;
            padding: 45px 35px;
            border-radius: 14px;
            margin-bottom: 30px;
        }

        .hero h1 {
            font-size: 32px;
            margin: 0 0 12px;
        }

        .hero p {
            line-height: 1.7;
            max-width: 650px;
        }

        .search-form {
            display: flex;
            gap: 10px;
            margin-top: 22px;
            max-width: 650px;
        }

        .search-form input {
            flex: 1;
            min-width: 0;
            padding: 13px 15px;
            border: 0;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            padding: 11px 17px;
            background: #15803d;
            color: white;
            border: 0;
            border-radius: 7px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
        }

        .btn:hover {
            background: #166534;
        }

        .btn-white {
            background: white;
            color: #14532d;
        }

        .btn-white:hover {
            background: #dcfce7;
        }

        .section-title {
            margin: 30px 0 17px;
        }

        .section-title h2 {
            margin: 0 0 6px;
            font-size: 22px;
        }

        .section-title p {
            color: #718078;
            margin: 0;
            font-size: 14px;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
            gap: 18px;
        }

        .card {
            background: white;
            border: 1px solid #e5eae6;
            border-radius: 11px;
            padding: 22px;
            box-shadow: 0 2px 7px rgba(0,0,0,.03);
        }

        .card h3 {
            margin: 0 0 10px;
        }

        .card p {
            color: #718078;
            font-size: 14px;
            line-height: 1.6;
        }

        .stat {
            font-size: 23px;
            font-weight: bold;
            color: #14532d;
            margin-top: 12px;
            overflow-wrap: anywhere;
        }

        .stat-label {
            font-size: 13px;
            color: #718078;
        }

        .table-wrapper {
            overflow-x: auto;
            background: white;
            border: 1px solid #e5eae6;
            border-radius: 10px;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 550px;
        }

        th, td {
            padding: 14px 16px;
            text-align: left;
            border-bottom: 1px solid #edf0ed;
            font-size: 14px;
        }

        th {
            background: #f0fdf4;
            color: #14532d;
        }

        .text-right {
            text-align: right;
        }

        .text-green {
            color: #15803d;
            font-weight: bold;
        }

        .text-red {
            color: #dc2626;
            font-weight: bold;
        }

        .muted {
            color: #718078;
            font-size: 13px;
        }

        .empty {
            padding: 35px;
            background: white;
            text-align: center;
            border-radius: 10px;
            color: #718078;
        }

        .pagination {
            margin: 18px 0 30px;
        }

        .footer {
            background: #123d27;
            color: white;
            padding: 25px 6%;
            text-align: center;
            font-size: 13px;
        }

        .footer p {
            opacity: .8;
        }

        .badge {
            display: inline-block;
            background: #dcfce7;
            color: #166534;
            padding: 5px 10px;
            border-radius: 30px;
            font-size: 11px;
        }

        @media(max-width: 600px) {
            .hero {
                padding: 30px 20px;
            }

            .hero h1 {
                font-size: 25px;
            }

            .search-form {
                flex-direction: column;
            }

            .navbar-inner {
                align-items: flex-start;
            }

            .nav-links {
                gap: 13px;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

    <header class="navbar">
        <div class="navbar-inner">

            <a href="{{ route('public.masjid.index') }}" class="brand">
                SIMAK-Masjid
                <small>Sistem Informasi Manajemen Masjid</small>
            </a>

            <nav class="nav-links">
                @isset($tenant)

                    {{-- Profil Masjid --}}
                    <a href="{{ route('public.masjid.profil', $tenant->slug) }}"
                        class="flex items-center gap-2 text-white hover:text-green-200">
                        <i class="fas fa-mosque"></i>
                        <span>Profil Masjid</span>
                    </a>
                    {{-- Papan Informasi --}}
                    <a href="{{ route('public.masjid.show', $tenant->slug) }}"
                        class="flex items-center gap-2 text-white hover:text-green-200">
                        <i class="fas fa-clipboard-list"></i>
                        <span>Papan Informasi</span>
                    </a>


                    {{-- Transparansi Keuangan --}}
                    <a href="{{ route('public.masjid.transparansi', $tenant->slug) }}"
                        class="flex items-center gap-2 text-white hover:text-green-200">
                        <i class="fas fa-wallet"></i>
                        <span>Keuangan</span>
                    </a>

                    {{-- Inventaris --}}
                    <a href="{{ route('public.masjid.inventaris', $tenant->slug) }}"
                        class="flex items-center gap-2 text-white hover:text-green-200">
                        <i class="fas fa-boxes-stacked"></i>
                        <span>Inventaris</span>
                    </a>


                    @endisset
                    {{-- Login Admin --}}
                    <div class="w-9 h-9 rounded-full bg-green-700 flex items-center justify-center cursor-pointer">
                        <a href="{{ url('/admin') }}"
                            class="w-9 h-9 rounded-full bg-green-700 flex items-center justify-center text-white hover:bg-green-600 transition"
                            title="Login Admin"
                            aria-label="Login Admin">

                                <i class="fas fa-user"></i>

                        </a>
                    </div>
            </nav>

        </div>
    </header>

    <main class="container">
        @yield('content')
    </main>

    <footer class="footer">
        <strong>SIMAK-Masjid</strong>
        <p>
            Transparansi informasi dan pengelolaan masjid.
        </p>
        <p>
            &copy; {{ date('Y') }} SIMAK-Masjid
        </p>
    </footer>

</body>
</html>
