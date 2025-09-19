<!DOCTYPE html>
<html lang="id" class="">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Sistem Presensi')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        .btn-success {
            background: linear-gradient(90deg, #16a34a, #22c55e) !important; 
            border: none !important;
            color: white !important;
            font-weight: 600;
            transition: all 0.3s ease;
            }

        .btn-success:hover {
            background: linear-gradient(90deg, #15803d, #16a34a) !important;
            transform: scale(1.03);
            }
    </style>
</head>
<body class="bg-gray-100 min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-gradient-to-r from-blue-900 to-blue-700 text-white p-4 flex items-center justify-between shadow">
    <div class="flex items-center space-x-3">
        <img src="/images/logo.png" alt="Logo" class="h-10 w-10 rounded-full bg-white p-1">
        <h1 class="text-2xl font-bold">Sistem Presensi</h1>
    </div>
    
</header>

    <!-- Main content -->
    <main class="flex-1 p-6">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-gray-200 text-center p-4">
        &copy; {{ date('Y') }} Sistem Presensi
    </footer>

</body>
</html>
