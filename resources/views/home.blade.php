<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Restaurant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* ===== Navbar ===== */
    .main-nav {
        background: #343a40;
    }
    .main-nav .nav-link {
        color: #fff !important;
        font-weight: 500;
        transition: 0.3s;
    }
    .main-nav .nav-link:hover {
        color: #ff3b9d !important; 
    }

    /* ===== Footer ===== */
    .main-footer {
        background: #343a40;
        color: #fff;
        padding: 30px 0;
        margin-top: 50px;
    }
    .main-footer a {
        color: #ff3b9d;
        text-decoration: none;
    }
    .main-footer a:hover {
        text-decoration: underline;
    }

    /* ===== Hero/Menu Buttons ===== */
    .category-btns a {
        transition: 0.3s;
    }
    .category-btns a:hover {
        background-color: #ff3b9d;
        color: #fff !important;
        border-color: #ff3b9d !important;
    }
</style>
</head>
<body>

<!-- ===== Navbar ===== -->
<nav class="navbar navbar-expand-lg main-nav">
    <div class="container">
        <a class="navbar-brand text-white fw-bold" href="{{ route('home') }}">MyRestaurant</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('meals.index') }}">Menu</a></li>

            </ul>
        </div>
    </div>
</nav>

<div class="container">
    <h2 class="text-center my-4">Our Menu</h2>

    <div class="text-center mb-4 category-btns">
        @foreach($categories as $category)
        <a href="{{ route('category.filter', $category->id) }}" class="btn btn-outline-dark m-1">
            {{ $category->name }}
        </a>
        @endforeach
        <a href="{{ route('home') }}" class="btn btn-outline-secondary m-1">Show All</a>
    </div>

    <!-- ===== Meals Grid ===== -->
    <div class="row">
        @forelse($meals as $meal)
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">
                @if($meal->image)
                <img src="{{ asset('storage/' . $meal->image) }}" class="card-img-top" alt="{{ $meal->name }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $meal->name }}</h5>
                    <p class="card-text">{{ Str::limit($meal->description, 100) }}</p>
                    <p class="fw-bold">${{ number_format($meal->price, 2) }}</p>
                    <p class="text-muted">Category: {{ $meal->category->name }}</p>
                </div>
            </div>
        </div>
        @empty
        <p class="text-center">No meals available for this category.</p>
        @endforelse
    </div>
</div>

<!-- ===== Footer ===== -->
<footer class="main-footer">
    <div class="container text-center">
        <p class="mb-2">© {{ date('Y') }} MyRestaurant. All Rights Reserved.</p>
        <p>
            <a href="#">Facebook</a> |
            <a href="#">Instagram</a> |
            <a href="#">Twitter</a>
        </p>
    </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
