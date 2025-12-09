@extends('layouts.app')

@section('title', 'My portfolio - Erbenslide Augustin')

@section('content')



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
