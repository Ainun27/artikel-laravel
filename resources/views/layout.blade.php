<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Artikel App</title>

    @stack('styles')
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f8fb;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }

        .sidebar {
            width: 220px;
            background-color: #0077cc;
            color: white;
            padding: 20px 15px;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 100;
        }

        .sidebar h2 {
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .sidebar hr {
            border: 0;
            border-top: 1px solid rgba(255, 255, 255, 0.3);
            margin: 10px 0 20px;
        }

        .sidebar a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            padding: 8px 12px;
            border-radius: 5px;
            transition: background 0.2s ease;
        }

        .sidebar a:hover {
            background-color: #005fa3;
        }

        .main-content {
            flex: 1;
            margin-left: 220px; /* kompensasi sidebar */
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .dropdown-menu {
            min-width: 150px;
        }


        .navbar {
            background-color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #ddd;
        }

        .navbar h1 {
            font-size: 1.3rem;
            font-weight: bold;
            color: #0077cc;
            margin: 0;
        }

        .logout-button-navbar {
            background-color: #0077cc;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button-navbar:hover {
            background-color: #005fa3;
        }

        .content-wrapper {
            flex: 1;
            padding: 30px;
            max-width: 1000px;
            margin: 0 auto;
            width: 100%;
        }

        footer {
            text-align: center;
            color: #888;
            font-size: 0.9rem;
            padding: 20px 10px 10px;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <h2>Admin Panel</h2>
        <hr>
        <a href="{{ route('dashboard') }}">Dashboard</a>
        <a href="{{ route('artikels.index') }}">Artikel</a>
        <a href="{{ route('kategoris.index') }}">Kategori</a>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <!-- Navbar -->
<div class="navbar d-flex justify-content-between align-items-center">
    <h1 class="m-0">Artikel Admin</h1>

    <div class="dropdown">
        <button class="btn btn-outline-primary dropdown-toggle" type="button" id="dropdownUser" data-bs-toggle="dropdown" aria-expanded="false">
            {{ Auth::user()->name }}
        </button>
        <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownUser">
            <li>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="dropdown-item">Logout</button>
                </form>
            </li>
        </ul>
    </div>
</div>


        <!-- Content -->
        <div class="content-wrapper">
            @yield('content')
        </div>

        <!-- Footer -->
        <footer>
            &copy; {{ date('Y') }} - Universitas Pelita Bangsa
        </footer>
    </div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
