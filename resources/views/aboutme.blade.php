@extends('layouts.app')


@section('title', 'About Me - Erbenslide')


@section('content')


<!-- ABOUT ME SECTION -->
<section class="container py-5" style="background-color:#f7f4ee;">
    <div class="row align-items-center g-5">

        <!-- IMAGE LEFT -->
        <div class="col-lg-5 text-center">
            <img src="{{ asset('images/about-photo.jpg') }}"
                 alt="Erbenslide Augustin"
                 class="img-fluid rounded-3"
                 style="max-width: 420px;">
        </div>

        <!-- TEXT RIGHT -->
        <div class="col-lg-7">

            <h2 class="text-center mb-4"
                style="font-family:'Playfair Display', serif; font-size:2rem; letter-spacing:0.1em;">
                ABOUT ME
            </h2>

            <p style="font-size:1.8rem; line-height:1.7; color:#555;">
                I'm Erbenslide Augustin, a UGC creator, content creator, and fashion model passionate 
                about crafting authentic, relatable, and visually captivating content. I specialize in 
                storytelling through lifestyle, wellness, and soft–aesthetic visuals that feel genuine 
                and emotionally engaging. My work focuses on capturing intentional, everyday moments 
                and transforming them into narratives that inspire, connect, and build trust.
                I help brands engage their audiences through emotion, creativity, and purpose — bringing 
                calm energy, depth, and authenticity to every collaboration.
            </p>


        </div>

    </div>
</section>

@endsection
