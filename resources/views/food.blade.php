<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Food App</title>

    <!-- Bootstrap 5 CDN -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .card img {
            border-radius: 10px;
        }
        .category-btn {
            margin: 5px;
        }
        .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-dark bg-dark mb-4">
    <div class="container">
        <a class="navbar-brand" href="/">🍽️ Food App</a>
        <!-- <a class="btn btn-outline-light" href="/random">Random Food</a> -->
    </div>
</nav>

<div class="container">
    @yield('content')
   <div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm mb-4">
            <img src="{{ $food['image'] ?? '#' }}" class="card-img-top" alt="{{ $foodName }}">
            <div class="card-body text-center">
                <h5 class="card-title">🍽️ {{ $foodName }}</h5>
                <a href="{{ url('/random') }}" class="btn btn-primary mt-3">Get Another Food</a>
            </div>
        </div>
    </div>
</div>
</div>
</div>

</body>
</html>
