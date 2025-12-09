<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'My portfolio')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap 5 (CDN) -->
    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@500;600;700&family=Montserrat:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: "Montserrat", system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background-color: #f7f4ee;
        }

        .navbar {
            background-color: #f7f4ee;
        }

        .navbar-nav .nav-link {
            font-size: 0.9rem;
            letter-spacing: 0.03em;
            color: #6b6b6b;
        }

        .navbar-nav .nav-link.active {
            font-weight: 600;
            color: #000;
        }

        .hero {
            min-height: calc(100vh - 60px);
            display: flex;
            align-items: stretch;
        }

        .hero-image {
            background: #fff;
            overflow: hidden;
        }

        .hero-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .hero-text {
            background-color: #f7f4ee;
            display: flex;
            align-items: center;
            padding: 3rem 4rem;
        }

        @media (max-width: 992px) {
            .hero-text {
                padding: 2.5rem 1.5rem;
            }
        }

        .hero-name {
            font-family: "Playfair Display", serif;
            font-size: 3.5rem;
            line-height: 1.1;
            color: #9b7a45;
        }

        @media (max-width: 576px) {
            .hero-name {
                font-size: 2.4rem;
            }
        }

        .hero-subtitle {
            margin-top: 0.75rem;
            font-size: 0.9rem;
            text-transform: lowercase;
            letter-spacing: 0.12em;
            color: #7b7b7b;
        }
    </style>

    @stack('styles')
</head>
<body>
    <!-- NAVBAR TOP -->
<nav class="navbar navbar-expand-lg border-bottom">
    <div class="container-fluid px-5">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse justify-content-center" id="mainNav">
            <ul class="navbar-nav gap-3">
                <li class="nav-item">
                    <a class="nav-link active" href="#">My portfolio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/aboutme">About Me</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Why Work</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Explore my works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Works</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">Collaborations</a>
                </li>
            </ul>
        </div>
    </div>
</nav>

    @yield('content')

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
