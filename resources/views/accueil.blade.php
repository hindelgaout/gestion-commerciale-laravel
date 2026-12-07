@extends('layouts.app') 
@section('title', 'Accueil') 
@section('content')
<div class="accueil-background">
    <h1>Gestion Commerciale</h1>
    <p>
        Bienvenue sur notre application de gestion commerciale.
        Cette plateforme permet de gérer facilement les clients,
        les fournisseurs, les articles et les commandes.
    </p> 
    <a class="btn" href="{{ route('services') }}">Découvrir nos services</a>
    <br><br>
    <a href="{{ route('contact') }}" class="btn">
            Contactez-nous
        </a>
</div>

@endsection 