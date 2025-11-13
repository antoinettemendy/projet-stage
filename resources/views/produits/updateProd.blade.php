@extends('layouts.admin.app')

@section('title', 'Modifier un produit')

@section('content')
<div class="container mt-5">
    <h1 class="mb-4">Modifier un produit</h1>
    <hr>

    {{-- Affichage des erreurs --}}
    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>⚠️ Erreur :</strong>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Fermer"></button>
        </div>
    @endif

    <form action="{{ route('update', $produits->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Image --}}
        <div class="mb-3">
            <label for="image" class="form-label"><strong>Image du produit :</strong></label>
            <input type="file" id="image" name="image" class="form-control" accept="image/*">
            @if($produits->image)
                <img src="{{ asset('storage/' . $produits->image) }}" alt="Image produit" class="mt-2" width="120">
            @endif
        </div>

        {{-- Nom --}}
        <div class="mb-3">
            <label for="nom" class="form-label"><strong>Nom du produit :</strong></label>
            <input type="text" class="form-control" id="nom" name="nom"
                   placeholder="Ex: Chaussures en cuir"
                   value="{{ old('nom', $produits->nom) }}" required>
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label"><strong>Description :</strong></label>
            <textarea id="description" class="form-control" name="description" rows="3"
                      placeholder="Décrivez le produit...">{{ old('description', $produits->description) }}</textarea>
        </div>

        {{-- Quantité --}}
        <div class="mb-3">
            <label for="quantite" class="form-label"><strong>Quantité :</strong></label>
            <input type="number" class="form-control" id="quantite" name="quantite" min="1"
                   value="{{ old('quantite', $produits->quantite) }}" required>
        </div>

        {{-- Prix --}}
        <div class="mb-3">
            <label for="prix" class="form-label"><strong>Prix (FCFA) :</strong></label>
            <input type="number" class="form-control" id="prix" name="prix" min="0"
                   value="{{ old('prix', $produits->prix) }}" required>
        </div>

        {{-- Catégorie --}}
        <div class="mb-3">
            <label for="categorie" class="form-label"><strong>Catégorie :</strong></label>
            <select id="categorie" name="categorie_id" class="form-select" required>
                <option value="">-- Sélectionnez une catégorie --</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}"
                        {{ old('categorie_id', $produits->categorie_id) == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>


        {{-- Bouton --}}
        <div class="text-center mt-4">
            <button type="submit" class="btn btn-success px-4">Enregistrer</button>
        </div>

    </form>
</div>
@endsection
