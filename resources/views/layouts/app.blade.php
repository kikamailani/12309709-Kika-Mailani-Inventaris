<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700" rel="stylesheet" />

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="{{ asset('image/logo/logoinvetaris.png') }}">

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-light" style="font-family: 'Plus Jakarta Sans', sans-serif;">

    <div id="app">
        <nav class="navbar navbar-expand-lg bg-white shadow-sm sticky-top px-4">
            <div class="container-fluid">
                <a class="navbar-brand fw-bold text-primary d-flex align-items-center" href="/">
                    <div class="bg-primary rounded-3 p-1 me-2 d-flex">
                        <i class="bi bi-box-seam text-white fs-5"></i>
                    </div>
                    <span>Inventaris</span>
                </a>

                <div class="ms-auto">
                    @auth
                        <div class="dropdown">
                            <a class="d-flex align-items-center text-dark text-decoration-none dropdown-toggle border rounded-pill px-3 py-1 bg-light"
                                href="#" role="button" data-bs-toggle="dropdown">
                                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&background=0D6EFD&color=fff"
                                    class="rounded-circle me-2" width="30">
                                <span class="small fw-bold">{{ Auth::user()->name }}</span>
                            </a>

                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2 p-2 rounded-4">

                                <li>
                                    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf
                                    </form>
                                    <a class="dropdown-item rounded-3 py-2 text-danger" href="{{ route('logout') }}"
                                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i> Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    @endauth
                </div>
            </div>
        </nav>

        <div class="container-fluid">
            <div class="row">
                <nav class="col-lg-2 bg-white border-end px-3 pt-4 sticky-top d-none d-lg-block"
                    style="top: 72px; height: calc(100vh - 72px); overflow-y: auto;">
                    @if(Auth::user()->role == 'admin')
                        <p class="text-muted small fw-bold mb-3 ps-2" style="letter-spacing: 1px;">MAIN MENU</p>

                        <div class="nav nav-pills flex-column">
                            <a href="/dashboard"
                                class="nav-link text-dark fw-medium mb-1 {{ Request::is('dashboard') ? 'active text-white shadow' : '' }}">
                                <i
                                    class="bi bi-grid-1x2-fill me-2 {{ Request::is('dashboard') ? '' : 'text-primary' }}"></i>
                                Dashboard
                            </a>

                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('categories*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#categoryMenu">
                                    <span><i class="bi bi-tags-fill me-2 text-warning"></i> Categories</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('categories*') ? 'show' : '' }}" id="categoryMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/categories"
                                                class="nav-link small py-1 text-secondary {{ Request::is('categories') ? 'fw-bold text-primary' : '' }}">Data
                                                Kategori</a></li>

                                    </ul>
                                </div>
                            </div>

                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('items*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#itemMenu">
                                    <span><i class="bi bi-box-fill me-2 text-success"></i> Items</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('items*') ? 'show' : '' }}" id="itemMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/items"
                                                class="nav-link small py-1 text-secondary {{ Request::is('items') ? 'fw-bold text-primary' : '' }}">Item
                                                Inventory</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small fw-bold mb-3 ps-2" style="letter-spacing: 1px;">USER</p>
                        <div class="nav nav-pills flex-column">


                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('users*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#usersMenu">
                                    <span><i class="bi bi-tags-fill me-2 text-warning"></i>Users</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('users*') ? 'show' : '' }}" id="usersMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/users"
                                                class="nav-link small py-1 text-secondary {{ Request::is('users') ? 'fw-bold text-primary' : '' }}">Admin</a>
                                        </li>

                                    </ul>
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/staff"
                                                class="nav-link small py-1 text-secondary {{ Request::is('staff') ? 'fw-bold text-primary' : '' }}">Operator</a>
                                        </li>

                                    </ul>
                                </div>
                            </div>


                        </div>
                    @else
                        <p class="text-muted small fw-bold mb-3 ps-2" style="letter-spacing: 1px;">MAIN MENU</p>

                        <div class="nav nav-pills flex-column">
                            <a href="/dashboard"
                                class="nav-link text-dark fw-medium mb-1 {{ Request::is('dashboard') ? 'active text-white shadow' : '' }}">
                                <i
                                    class="bi bi-grid-1x2-fill me-2 {{ Request::is('dashboard') ? '' : 'text-primary' }}"></i>
                                Dashboard
                            </a>


                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('items*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#itemMenu">
                                    <span><i class="bi bi-box-fill me-2 text-success"></i> Items</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('items*') ? 'show' : '' }}" id="itemMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/items"
                                                class="nav-link small py-1 text-secondary {{ Request::is('items') ? 'fw-bold text-primary' : '' }}">Item
                                                Inventory</a></li>
                                    </ul>
                                </div>
                            </div>

                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('lendings*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#lendingsMenu">
                                    <span><i class="bi bi-arrow-left-right me-2 text-info"></i>Lending</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('lendings*') ? 'show' : '' }}" id="lendingsMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">
                                        <li><a href="/lendings"
                                                class="nav-link small py-1 text-secondary {{ Request::is('lendings') ? 'fw-bold text-primary' : '' }}">lending</a>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        <p class="text-muted small fw-bold mb-3 ps-2" style="letter-spacing: 1px;">USER</p>
                        <div class="nav nav-pills flex-column">


                            <div class="mt-2">
                                <a class="nav-link text-dark fw-medium d-flex justify-content-between align-items-center {{ Request::is('users*') ? 'bg-light' : '' }}"
                                    data-bs-toggle="collapse" href="#usersMenu">
                                    <span><i class="bi bi-tags-fill me-2 text-warning"></i>Users</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </a>
                                <div class="collapse {{ Request::is('staff*') ? 'show' : '' }}" id="usersMenu">
                                    <ul class="nav flex-column ms-3 mt-1 border-start">

                                        <li>
                                            <a href="{{ route('staff.edit.profile') }}"
                                                class="nav-link small py-1 text-secondary {{ Request::is('staff/edit') ? 'fw-bold text-primary' : '' }}">
                                                Edit Profile
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </div>


                        </div>
                    @endif
                </nav>

                <main class="col-lg-10 ms-sm-auto p-0">
                    <div class="p-4 p-md-5 min-vh-100">
                        @yield('content')
                    </div>

                    <footer class="bg-white border-top py-4 text-center text-muted small">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </footer>
                </main>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</body>

</html>