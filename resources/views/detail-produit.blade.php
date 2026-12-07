
@extends('layouts.app')

@section('title', 'Détail Produit')

@section('content')

<h1>Détail du Produit</h1>

<div class="detail-container">
    
   <div class="detail-image">
    <img src="{{ asset('images/' . $produit['image']) }}"
         alt="{{ $produit['nom'] }}">
</div>
    <div class="detail-header">
        <h2>{{ $produit['nom'] }}</h2>
        <h3>{{ $produit['prix'] }} DH</h3>
    </div>

 

    <p class="description">{{ $produit['description'] }}</p>

    <div class="detail-info">

        <div class="info-item">
            <strong>Marque</strong>
            <span>{{ $produit['marque'] }}</span>
        </div>

        <div class="info-item">
            <strong>Catégorie</strong>
            <span>{{ $produit['categorie'] }}</span>
        </div>

        <div class="info-item">
            <strong>Référence</strong>
            <span>{{ $produit['reference'] }}</span>
        </div>

        <div class="info-item">
            <strong>Disponibilité</strong>
            <span>{{ $produit['disponibilite'] }}</span>
        </div>

        <div class="info-item">
            <strong>Garantie</strong>
            <span>{{ $produit['garantie'] }}</span>
        </div>

    </div>

    <h3>Caractéristiques techniques</h3>

    <ul class="specifications">
        @foreach($produit['caracteristiques'] as $caracteristique)
            <li>{{ $caracteristique }}</li>
        @endforeach
    </ul>

    <a class="btn" href="{{ route('produit') }}">
        Retour aux produits
    </a>

</div>

<style>
.detail-container {
    width: 100%;
    padding: 20px;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    box-sizing: border-box;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.detail-header h3 {
    color: green;
}

.description {
    margin: 15px 0 25px;
}

.detail-info {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin-bottom: 25px;
}

.info-item {
    flex: 1 1 140px;
    padding: 15px;
    background: #f4f7fb;
    border-radius: 8px;
}

.info-item strong,
.info-item span {
    display: block;
    margin-bottom: 8px;
}

.detail-container h3 {
    color: #1e3a5f;
}

.specifications {
    display: flex;
    flex-wrap: wrap;
    gap: 12px;
    padding: 0;
    list-style: none;
    margin-bottom: 25px;
}

.specifications li {
    flex: 1 1 200px;
    padding: 12px;
    background: #f4f7fb;
    border-left: 3px solid #1876a3;
    border-radius: 5px;
}
</style>

@endsection
