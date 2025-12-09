<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - MyRestaurant</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* ===== Body ===== */
    body {
        background: url('https://images.unsplash.com/photo-1565299624946-b28f40a0ae38?auto=format&fit=crop&w=1350&q=80') no-repeat center center;
        background-size: cover;
        font-family: 'Nunito', sans-serif;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    /* ===== Login Card ===== */
    .login-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 12px;
        padding: 40px;
        max-width: 400px;
        width: 100%;
        box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    }

    .login-card h2 {
        text-align: center;
        font-weight: 700;
        margin-bottom: 30px;
    }

    .form-control:focus {
        border-color: #ff3b9d;
        box-shadow: 0 0 0 0.2rem rgba(255, 59, 157, 0.25);
    }

    .btn-login {
        background: #000;
        color: #fff;
        border: 2px solid #000;
        transition: 0.3s;
        border-radius: 6px;
        font-weight: 600;
    }

    .btn-login:hover {
        background: #ff3b9d;
        border-color: #ff3b9d;
        color: #fff;
    }

    .login-footer {
        text-align: center;
        margin-top: 20px;
        font-size: 14px;
    }

    .login-footer a {
        color: #ff3b9d;
        text-decoration: none;
        font-weight: 500;
    }
    .login-footer a:hover {
        text-decoration: underline;
    }
</style>
</head>
<body>

<div class="login-card">
    <h2>Login to MyRestaurant</h2>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="mb-3">
            <label for="email" class="form-label">Email address</label>
            <input type="email" name="email" class="form-control" id="email" placeholder="Enter email" required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" name="password" class="form-control" id="password" placeholder="Enter password" required>
        </div>

        <button type="submit" class="btn btn-login w-100">Login</button>
    </form>

    <div class="login-footer">
        <p>Don't have an account? <a href="{{ route('register') }}">Register</a></p>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
