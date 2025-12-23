<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Manajemen Data Alkohol')</title>

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }
        .navbar-brand {
            font-weight: bold;
        }
        .card {
            border-radius: 12px;
        }
        footer {
            font-size: 14px;
            color: #777;
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
    <div class="container">
        <a class="navbar-brand" href="/alkohol">🍺 Data Alkohol</a>
    </div>
</nav>

<!-- CONTENT -->
<div class="container mt-4">
    <div class="card shadow-sm">
        <div class="card-body">
            @yield('content')
        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="text-center mt-4 mb-3">
    <p>© {{ date('Y') }} UTS Web Programming | Laravel + JSON</p>
</footer>

</body>
</html>
