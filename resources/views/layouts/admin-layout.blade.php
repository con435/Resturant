<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title','Admin Dashboard')</title>
    <link rel="stylesheet" href="{{ asset('../css/bootstrap.min.css') }}">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f8;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            background-color: #1f2937; 
            color: #f8fafc;
            position: fixed;
            width: 250px;
            transition: all 0.3s;
        }

        .sidebar h4 {
            text-align: center;
            margin-bottom: 1.5rem;
            font-weight: bold;
        }

        .sidebar .nav-link {
            color: #f8fafc;
            padding: 10px 20px;
            margin: 5px 0;
            border-radius: 8px;
            transition: 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: #374151;
            color: #fff;
            text-decoration: none;
        }

        .sidebar .btn-logout {
            margin-top: 20px;
            width: calc(100% - 40px);
        }

        /* Main Content */
        main {
            margin-left: 250px;
            padding: 30px;
            min-height: 100vh;
        }

        /* Header */
        header {
            background-color: #f8fafc;
            padding: 15px 30px;
            border-bottom: 1px solid #e5e7eb;
            margin-left: 250px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                height: auto;
                width: 100%;
            }

            main {
                margin-left: 0;
            }

            header {
                margin-left: 0;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <nav class="sidebar d-flex flex-column py-4">
        <h4>Restaurant Admin</h4>
        <ul class="nav flex-column px-2">
            <li class="nav-item"><a href="{{ route('dashboard') }}" class="nav-link"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a></li>
            <li class="nav-item"><a href="{{ route('categories.index') }}" class="nav-link"><i class="bi bi-card-list me-2"></i> Categories</a></li>
            <li class="nav-item"><a href="{{ route('meals.index') }}" class="nav-link"><i class="bi bi-basket me-2"></i> Meals</a></li>
            <li class="nav-item mt-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-logout"><i class="bi bi-box-arrow-right me-2"></i> Logout</button>
                </form>
            </li>
        </ul>
    </nav>

    <!-- Main content -->
    <main>
        @yield('content')
    </main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
