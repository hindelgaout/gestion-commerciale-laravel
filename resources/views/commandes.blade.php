@extends('layouts.app')
@section('title', 'Commandes')
@section('content')
    <h1>Liste des commandes</h1>
    {{-- <p>Suivez les commandes et consultez leurs informations.</p>
    @php
        $totalCommandes = count($commandes);
        $enAttente = collect($commandes)->where('statut', 'En attente')->count();
        $montantTotal = collect($commandes)->sum('total');
    @endphp --}}

    {{-- <div class="commandes-stats">

        <div class="stat-card">
            <strong>Total commandes</strong>
            <h2>{{ $totalCommandes }}</h2>
        </div>

        <div class="stat-card">
            <strong>En attente</strong>
            <h2>{{ $enAttente }}</h2>
        </div>

        <div class="stat-card">
            <strong>Montant total</strong>
            <h2>{{ number_format($montantTotal, 2, ',', ' ') }} DH</h2>
        </div>

    </div> --}}


    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>N° commande</th>
                    <th>Client</th>
                    {{-- <th>Produit</th> --}}
                    {{-- <th>Quantité</th> --}}
                    <th>Date</th>
                    <th>Total (DH)</th>
                    {{-- <th>Statut</th> --}}
                </tr>
            </thead>
            <tbody>
                @foreach ($commandes as $commande)
                    <tr>
                        <td>{{ $commande->numero }}</td>
                        <td>{{ $commande->client }}</td>
                        <td>{{ $commande->date }}</td>
                        <td>{{ $commande->total }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
