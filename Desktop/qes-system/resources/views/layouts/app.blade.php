<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>

    <!-- Bootstrap 5 CDN for quick styling -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
        body {
            background: #f0f4f8;
            font-family: "Segoe UI", sans-serif;
        }

        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #0d6efd;
        }

        .card {
            border-radius: 1rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
        }

        .btn-primary {
            background-color: #0d6efd;
            border: none;
        }

        .btn-primary:hover {
            background-color: #0b5ed7;
        }
    </style>
</head>
<body>

  <!-- Navbar -->
<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm mb-4">
    <div class="container">

        <!-- Brand -->
        <a class="navbar-brand fw-bold text-primary" href="{{ route('dashboard.index') }}">
            BUDGET
        </a>

        <!-- Mobile toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
            aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Navbar links -->
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">

                <!-- Dashboard link -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard.index') }}">
                        Dashboard
                    </a>
                </li>

                <!-- Work Plan Dashboard -->
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('work-plan.index') }}">
                        Work Plan Dashboard
                    </a>
                </li>

                <!-- Latest Work Plan link -->
                @php
                    use App\Models\Activity;
                    $latestActivity = Activity::latest()->first();
                @endphp
                @if($latestActivity)
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('work-plan.show', $latestActivity->id) }}">
                        Latest Work Plan
                    </a>
                </li>
                @endif

                <!-- Optional future dropdowns for reports -->
                {{-- 
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" id="reportsDropdown" role="button"
                        data-bs-toggle="dropdown" aria-expanded="false">
                        Reports
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="reportsDropdown">
                        <li><a class="dropdown-item" href="#">Monthly</a></li>
                        <li><a class="dropdown-item" href="#">Quarterly</a></li>
                    </ul>
                </li>
                --}}
<li class="nav-item">
    <a class="nav-link" href="{{ route('work-plan.analytics') }}">
        📊 Work Plan Analytics
    </a>
</li>
            </ul>
        </div>

    </div>
   
</nav>



    <!-- Page content -->
    <div class="container">
        @yield('content')
    </div>

    <!-- Bootstrap JS (optional) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
