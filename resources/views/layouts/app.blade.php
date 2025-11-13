<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'AIBM Job Portal')</title>

    <link rel="icon" type="image/png" href="{{ asset('storage/aibm logo/Aibmjob.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    @stack('styles')

    <!-- YOUR CSS HERE (same as before) -->
    <style>
        :root { /* ... your CSS ... */ }
        /* ... rest of your CSS ... */
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

<div class="page-loader" id="pageLoader">
    <div class="loader-spinner"></div>
</div>

@include('partials.navigation')

<div class="toast-container">
    @if(session('success')) <div class="toast align-items-center text-bg-success border-0 show" role="alert" data-bs-autohide="true" data-bs-delay="5000"> <div class="d-flex"> <div class="toast-body">Success: {{ session('success') }}</div> <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button> </div> </div> @endif
    @if(session('error')) <div class="toast align-items-center text-bg-danger border-0 show" role="alert" data-bs-autohide="true" data-bs-delay="5000"> <div class="d-flex"> <div class="toast-body">Error: {{ session('error') }}</div> <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button> </div> </div> @endif
</div>

<main>
    @yield('content')
</main>

@include('partials.footer')

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Toast
    document.addEventListener('DOMContentLoaded', () => {
        document.querySelectorAll('.toast').forEach(toast => new bootstrap.Toast(toast).show());
    });

    // Loader
    window.addEventListener('load', () => document.getElementById('pageLoader').classList.remove('active'));

    // Theme Toggle (keep your logic)
    // ... your theme code ...
</script>

@stack('scripts')
</body>
</html>