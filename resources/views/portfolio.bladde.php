@extends('layouts.app')

@section('title', 'My portfolio - Erbenslide Augustin')

@section('content')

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
                    <a class="nav-link" href="#">About Me</a>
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

<!-- HERO (PHOTO + TEXTE) -->
<section class="hero container-fluid px-0">
    <div class="row g-0 w-100">
        <!-- Colonne image -->
        <div class="col-lg-6 hero-image">
            <!-- 👇 image dans /public/images/portrait.jpg -->
            <img src="{{ asset('images/portrait.jpg') }}" alt="Erbenslide Augustin">
        </div>

        <!-- Colonne texte -->
        <div class="col-lg-6 hero-text">
            <div>
                <h1 class="hero-name">
                    Erbenslide<br>
                    Augustin
                </h1>
                <p class="hero-subtitle">Content creator</p>
            </div>
        </div>
    </div>
</section>

@endsection
