<!doctype html>
<html lang="bn">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>বালু ব্যবসা</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f3f4f2;
        }

        .side {
            background: #263a3f !important;
        }

        .side .nav-link {
            color: #fff;
        }

        .side .nav-link.active {
            background: #b98a3e;
        }
    </style>
</head>

<body>

    <div class="d-lg-flex min-vh-100">

        @auth

            <!-- Mobile Navbar -->
            <nav class="navbar side d-lg-none d-print-none px-3">
                <button class="btn btn-outline-light" data-bs-toggle="offcanvas" data-bs-target="#menu">
                    Menu
                </button>
            </nav>

            <!-- Sidebar -->
            <aside class="d-print-none offcanvas-lg offcanvas-start side p-3 flex-shrink-0" id="menu"
                style="width:230px">

                <div class="d-flex justify-content-between text-white mb-3">

                    <strong class="fs-5">বালু ব্যবসা</strong>

                    <button class="btn-close btn-close-white d-lg-none" data-bs-dismiss="offcanvas" data-bs-target="#menu">
                    </button>

                </div>

                <!-- Sidebar Menu -->
                <ul class="nav nav-pills flex-column w-100">

                    @foreach ([
            'dashboard' => 'Dashboard',
            'purchases' => 'বালু ক্রয়',
            'sales.create' => 'বালু বিক্রয়',
            'customers' => 'ক্রেতা',
            'payments' => 'টাকা জমা',
            'due' => 'বাকি তালিকা',
            'paid' => 'পরিশোধিত তালিকা',
            'reports' => 'হিসাব রিপোর্ট',
        ] as $route => $label)
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs($route) ? 'active' : '' }}" href="{{ route($route) }}">
                                {{ $label }}
                            </a>
                        </li>
                    @endforeach

                </ul>

                <!-- Logout -->
                <form method="post" action="{{ route('logout') }}" class="mt-3">

                    @csrf

                    <button class="btn btn-sm btn-outline-light">
                        Logout
                    </button>

                </form>

            </aside>

        @endauth

        <!-- Main Content -->
        <main class="flex-grow-1 p-3 p-lg-4" style="min-width:0">

            @if (session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger">

                    @foreach ($errors->all() as $e)
                        <div>{{ $e }}</div>
                    @endforeach

                </div>
            @endif

            @yield('content')

        </main>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
