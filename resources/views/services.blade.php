
@extends('layouts.app')

@section('title', 'Nos services')

@section('content')

<div class="services-page">

    <h1>Nos Services</h1>
    <p class="services-intro">
        Découvrez nos solutions informatiques adaptées à vos besoins.
    </p>

    <div class="services-container">

        @php
           

            $icons = [
                'fa-laptop',
                'fa-desktop',
                'fa-globe',
                'fa-mobile-screen',
                'fa-gear',
                'fa-screwdriver-wrench',
                'fa-headset'
            ];
        @endphp

        @foreach ($services as $index => $service)
            <div class="service-card">

                <div class="service-icon">
                    <i class="fa-solid {{ $icons[$index] ?? 'fa-computer' }}"></i>
                </div>

                <h3>{{ $service }}</h3>

                

            </div>
        @endforeach

    </div>

    <div class="services-contact">
        <h2>Besoin de nos services ?</h2>
        <p>Notre équipe est à votre disposition pour vous accompagner.</p>
        <a href="{{ route('contact') }}" class="btn">
            Contactez-nous
        </a>
    </div>

</div>

@endsection
