@extends('layouts.admin.app')

@section('content')
<div class="container py-5">
    <h1 class="mb-4 text-center">Commande #{{ $commande->id }}</h1>

    <div class="mb-4">
        <strong>Client :</strong> {{ $commande->client ?? 'Utilisateur' }}<br>
        <strong>Email :</strong> {{ $commande->email ?? 'N/A' }}<br>
        <strong>Adresse :</strong> {{ $commande->adresse ?? 'N/A' }}<br>
        <strong>Contact :</strong> {{ $commande->contact ?? 'N/A' }}<br>
        <strong>Status :</strong> {{ ucfirst($commande->status) }}<br>
        <strong>Date :</strong> {{ $commande->created_at->format('d/m/Y H:i') }}
    </div>

    <h4>Lignes de commande</h4>
    <table class="table table-bordered">
        <thead class="table-light">
            <tr>
                <th>Produit</th>
                <th>Prix unitaire</th>
                <th>Quantité</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            @foreach($commande->lignes as $ligne)
                <tr>
                    <td>{{ $ligne->produit->nom ?? 'Produit supprimé' }}</td>
                    <td>{{ number_format($ligne->prix_unitaire, 0, ',', ' ') }} FCFA</td>
                    <td>{{ $ligne->quantite }}</td>
                    <td>{{ number_format($ligne->prix_unitaire * $ligne->quantite, 0, ',', ' ') }} FCFA</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="text-end mt-3">
        <h5>Total de la commande : {{ number_format($commande->total, 0, ',', ' ') }} FCFA</h5>
    </div>

    <a href="{{ route('admin.commandes.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
</div>
@endsection
