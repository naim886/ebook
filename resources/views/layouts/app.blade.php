<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Ebook Store')</title>
    <meta name="description" content="Lightweight professional e-book store - Buy quality ebooks today">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        :root { --primary: #667eea; --secondary: #764ba2; }
        * { margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f9f9f9; }
        
        .navbar { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .navbar-brand { font-weight: 700; font-size: 1.5rem; }
        .navbar a { color: white !important; transition: opacity 0.3s; }
        .navbar a:hover { opacity: 0.8; }
        
        .hero { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); color: white; padding: 80px 0; text-align: center; }
        .hero h1 { font-size: 3rem; font-weight: 700; margin-bottom: 1rem; }
        .hero p { font-size: 1.2rem; margin-bottom: 2rem; opacity: 0.95; }
        
        .book-card { transition: all 0.3s; border: none; border-radius: 12px; overflow: hidden; box-shadow: 0 5px 15px rgba(0,0,0,0.08); }
        .book-card:hover { transform: translateY(-8px); box-shadow: 0 15px 30px rgba(0,0,0,0.15); }
        .book-card .card-body { padding: 1.5rem; }
        .book-card .card-title { font-weight: 600; color: var(--primary); margin-bottom: 0.5rem; }
        .book-card .price { font-size: 1.5rem; font-weight: 700; color: var(--secondary); margin: 1rem 0; }
        
        .category-link { padding: 12px 16px; border-radius: 8px; transition: all 0.3s; display: flex; align-items: center; gap: 10px; }
        .category-link:hover { background: var(--primary); color: white !important; transform: translateX(5px); }
        
        .section-title { font-size: 2rem; font-weight: 700; color: var(--primary); margin-bottom: 2rem; text-align: center; }
        
        .btn-primary { background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); border: none; transition: all 0.3s; }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 8px 20px rgba(102, 126, 234, 0.4); }
        
        .feature-icon { width: 60px; height: 60px; background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: white; font-size: 1.5rem; margin-bottom: 1rem; }
        
        footer { background: #1a1a1a; color: white; padding: 2rem 0; margin-top: 5rem; }
        footer a { color: var(--primary); text-decoration: none; }
        footer a:hover { text-decoration: underline; }
    </style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ route('landing') }}"><i class="bi bi-book-fill"></i> Ebook Store</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="nav">
        <ul class="navbar-nav ms-auto">
            <li class="nav-item"><a class="nav-link" href="{{ route('landing') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.login') }}">Admin</a></li>
        </ul>
    </div>
  </div>
</nav>

<main>
    @yield('content')
</main>

<footer>
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-4">
                <h5>Ebook Store</h5>
                <p>Professional, lightweight ebook marketplace.</p>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="{{ route('landing') }}">Home</a></li>
                    <li><a href="{{ route('admin.login') }}">Admin Panel</a></li>
                </ul>
            </div>
            <div class="col-md-4 mb-4">
                <h5>Contact</h5>
                <p>Email: info@ebookstore.com</p>
            </div>
        </div>
        <hr class="bg-secondary">
        <div class="text-center">
            <small>&copy; {{ date('Y') }} Ebook Store. All rights reserved.</small>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
