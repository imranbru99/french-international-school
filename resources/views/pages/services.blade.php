@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Francospan offers Baccalaureate Skills Diagnostic, French Math Coaching, Francophone Literature Block, Champs-Elysees Homework Lab, Lycee Prep Cohort, and Proviseur Progress Review across Paris, Marais, Montmartre, La Defense & Ile-de-France.</p>
        <div class="grid-3">
            @foreach([
                ['baccalaureate-skills-diagnostic','Baccalaureate Skills Diagnostic','https://images.unsplash.com/photo-1524177813758-c1d9f3b70437?auto=format&fit=crop&w=1600&q=80'],
                ['french-math-coaching','French Math Coaching','https://images.unsplash.com/photo-1523050854053-8deb96d68b7a?auto=format&fit=crop&w=1600&q=80'],
                ['francophone-literature-block','Francophone Literature Block','https://images.unsplash.com/photo-1573164713714-d95e436ab8d6?auto=format&fit=crop&w=1600&q=80'],
                ['champs-elysees-homework-lab','Champs-Elysees Homework Lab','https://images.unsplash.com/photo-1517076153301-b8edb1433088?auto=format&fit=crop&w=1600&q=80'],
                ['lycee-prep-cohort','Lycee Prep Cohort','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
                ['proviseur-progress-review','Proviseur Progress Review','https://images.unsplash.com/photo-153261904302-ba1644220b75?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
