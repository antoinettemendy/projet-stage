@extends('layouts.app')

@section('content')
<div class="container py-5">
    <h2 class="mb-4 text-primary">{{ $categorie->nom }}</h2>

    @if($categorie->produits->count() > 0)
        <div class="row g-4">
            @foreach($categorie->produits as $produit)
                <div class="col-md-4">
                    <div class="card h-100 shadow-sm">
                        <img src="{{ asset('storage/' . $produit->image) }}"
                             class="card-img-top"
                             alt="{{ $produit->nom }}"
                             style="height: 480px; width: 100%; object-fit: cover; object-position: center; border-top-left-radius: 0.5rem; border-top-right-radius: 0.5rem;">
                        <div class="card-body">
                            <h5 class="card-title">{{ $produit->nom }}</h5>
                            <p class="card-text text-muted">{{ Str::limit($produit->description, 80) }}</p>
                            <p class="fw-bold">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</p>
                            <a href="{{ route('detailProd', $produit->id) }}" class="btn btn-primary btn-sm">Voir détail</a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <p class="text-muted">Aucun produit disponible pour cette catégorie.</p>
    @endif
</div>
@endsection
