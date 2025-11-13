@extends('layouts.admin.app')

@section('title', 'Ajouter un produit')

@section('content')
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">
    <div class="container mt-5">
        <h1 class="mb-4">Ajouter un produit</h1>
        <hr>

        {{-- ✅ Affichage des erreurs --}}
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

        {{-- ✅ Formulaire d’ajout --}}
        <form action="{{ route('saveprod') }}" method="POST" enctype="multipart/form-data" class="form-group">
            @csrf

            {{-- ✅ Image --}}
            <div class="mb-3">
                <label for="image" class="form-label"><strong>Image du produit :</strong></label>
                <input type="file" id="image" name="image" class="form-control" accept="image/*" required>
                @error('image')
                    <small class="text-danger">{{ $message }}</small>
                @enderror
            </div>

            {{-- ✅ Nom --}}
            <div class="mb-3">
                <label for="nom" class="form-label"><strong>Nom du produit :</strong></label>
                <input type="text" class="form-control" id="nom" name="nom"
                       placeholder="Ex: Chaussures en cuir" value="{{ old('nom') }}" required>
            </div>

            {{-- ✅ Description --}}
            <div class="mb-3">
                <label for="description" class="form-label"><strong>Description :</strong></label>
                <textarea id="description" class="form-control" name="description"
                          placeholder="Décrivez le produit..." rows="3">{{ old('description') }}</textarea>
            </div>

            {{-- ✅ Quantité --}}
            <div class="mb-3">
                <label for="quantite" class="form-label"><strong>Quantité :</strong></label>
                <input type="number" class="form-control" id="quantite" name="quantite"
                       min="1" placeholder="Ex: 10" value="{{ old('quantite') }}" required>
            </div>

            {{-- ✅ Prix --}}
            <div class="mb-3">
                <label for="prix" class="form-label"><strong>Prix (FCFA) :</strong></label>
                <input type="number" class="form-control" id="prix" name="prix"
                       min="0" placeholder="Ex: 15000" value="{{ old('prix') }}" required>
            </div>

            {{-- ✅ Catégorie --}}
            <div class="mb-3">
                <label for="categorie_id" class="form-label"><strong>Catégorie :</strong></label>
                <select id="categorie_id" name="categorie" class="form-select" required>
                    <option value="">-- Sélectionnez une catégorie --</option>
                    @foreach($categories as $categorie)
                        <option value="{{ $categorie->nom }}"
                            {{ old('categorie') == $categorie->nom ? 'selected' : '' }}>
                            {{ $categorie->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- ✅ Bouton --}}
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary px-4">Enregistrer</button>
            </div>
        </form>
    </div>

    @include('layouts.admin.footer')
</div>
@endsection
