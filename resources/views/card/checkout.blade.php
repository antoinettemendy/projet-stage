@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">🛒 Finaliser votre commande</h1>
        <p class="text-muted">Veuillez remplir vos informations pour valider votre achat.</p>
    </div>

    @if($cartItems->count())

    <div class="row g-5">
        {{-- ✅ FORMULAIRE D’INFORMATION --}}
        <div class="col-lg-7">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-primary text-white fw-bold">Informations personnelles</div>
                <div class="card-body">
                    <form action="{{ route('commandes.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="client" class="form-label fw-semibold">Prénom et Nom</label>
                            <input
                                type="text"
                                class="form-control"
                                id="client"
                                name="client"
                                placeholder="Ex: Antoinette Mendy"
                                value="{{ Auth::check() ? Auth::user()->name : old('client') }}"
                                required
                            >
                        </div>


                        <div class="mb-3">
                            <label for="adresse" class="form-label fw-semibold">Adresse complète</label>
                            <input type="text" class="form-control" id="adresse" name="adresse" placeholder="Ex: Dakar, Point E" required>
                        </div>

                        <div class="mb-3">
                            <label for="contact" class="form-label fw-semibold">Numéro de téléphone</label>
                            <input type="text" class="form-control" id="contact" name="contact" placeholder="Ex: 77 123 45 67" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-semibold">Adresse Email</label>
                            <input type="email" class="form-control"
                                id="email"
                                name="email"
                                placeholder="Ex: exemple@gmail.com"
                                value="{{ Auth::check() ? Auth::user()->email : old('email') }}"
                                required>
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-success w-100 py-3 fw-bold">
                                ✅ Valider la commande
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- ✅ RÉSUMÉ DU PANIER --}}
        <div class="col-lg-5">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-dark text-white fw-bold">Résumé du panier</div>
                <div class="card-body">
                    <ul class="list-group mb-3">
                        @foreach($cartItems as $item)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <h6 class="my-0">{{ $item->name }}</h6>
                                    <small class="text-muted">Qté : {{ $item->quantity }}</small>
                                </div>
                                <span class="text-dark fw-bold">{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA</span>
                            </li>
                        @endforeach
                    </ul>

                    <div class="d-flex justify-content-between align-items-center">
                        <strong class="fs-5">Total :</strong>
                        <span class="fs-5 text-primary fw-bold">{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                    </div>

                    <div class="mt-4">
                        <p class="text-muted small">
                            <i class="bi bi-shield-lock"></i> Paiement sécurisé. Vos informations sont protégées.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @else
        <div class="alert alert-info text-center mt-5">
            Votre panier est vide 😕<br>
            <a href="{{ route('produits') }}" class="btn btn-outline-primary mt-3">Retour aux produits</a>
        </div>
    @endif
</div>
@endsection
