
@extends('layouts.app')

@section('title', 'Produit')

@section('content')

    <h1>Nos Produits</h1>

    <div class="products-container">

        @foreach($produits as $produit)

            <div class="product-card">
                <img src="{{ asset('images/' . $produit['image']) }}"
     alt="{{ $produit['nom'] }}"
     class="product-image">

                <h2>{{ $produit['nom'] }}</h2>

                <p>{{ $produit['description'] }}</p>

                <strong>{{ $produit['prix'] }} DH</strong>

                <br><br>

<a href="{{ route('produit.detail', ['id' => $loop->iteration]) }}">
    Voir le détail
</a>

            </div>

        @endforeach

    </div>

@endsection
