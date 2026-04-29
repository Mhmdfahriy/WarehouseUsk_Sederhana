<!DOCTYPE html>
<html lang="en">
<head>
    <title>Warehouse</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

@php
    $role = auth()->user()->role;
@endphp

<div class="d-flex">

    <!-- SIDEBAR DESKTOP -->
    <div class="bg-dark text-white p-3 d-none d-md-block" style="width:250px; min-height:100vh;">
        <h4>Menu</h4>
        <hr>
        @include('layouts.menu')
    </div>

    <!-- CONTENT -->
    <div class="flex-grow-1">

        <!-- NAVBAR -->
        <nav class="navbar navbar-expand bg-primary px-3">
            <div class="d-flex align-items-center">

                <!-- BUTTON MOBILE -->
                <button class="btn btn-light d-md-none me-2"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#sidebarMobile">
                    ☰
                </button>

                <span class="text-white fw-bold d-none d-md-block">
                    Warehouse
                </span>
            </div>

            <div class="ms-auto d-flex align-items-center gap-2">
                <span class="text-white small text-end">
                    Halo, {{ auth()->user()->name }} <br>
                    <small>({{ $role }})</small>
                </span>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </nav>

        <!-- ISI -->
        <div class="p-3">
            @yield('content')
        </div>

    </div>

</div>

<!-- SIDEBAR MOBILE -->
<div class="offcanvas offcanvas-start bg-dark text-white" 
     tabindex="-1"
     id="sidebarMobile"
     style="width: 200px;"
     data-bs-backdrop="false">
     
    <div class="offcanvas-header">
        <h5 class="offcanvas-title">Menu</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>

    <div class="offcanvas-body">
        @include('layouts.menu')
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>