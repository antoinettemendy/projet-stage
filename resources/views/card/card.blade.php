@extends('layouts.app')

@section('content')

<!-- Page Header Start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Mon Panier</h1>
    <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
        <li class="breadcrumb-item"><a href="{{ route('accueil') }}">Accueil</a></li>
        <li class="breadcrumb-item active text-white">Panier</li>
    </ol>
</div>
<!-- Page Header End -->

<!-- Cart Page Start -->
<div class="container-fluid py-5">
    <div class="container py-5">

        @if($cartItems->count())
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Produit</th>
                        <th>Prix unitaire</th>
                        <th>Quantité</th>
                        <th>Total</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($cartItems as $item)
                    <tr>
                        <td>{{ $item->name }}</td>
                        <td>{{ number_format($item->price, 0, ',', ' ') }} FCFA</td>
                        <td>
                            <form action="{{ route('panier.decrementer', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light">-</button>
                            </form>

                            {{ $item->quantity }}

                            <form action="{{ route('panier.incrementer', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-light">+</button>
                            </form>
                        </td>
                        <td>{{ number_format($item->price * $item->quantity, 0, ',', ' ') }} FCFA</td>
                        <td>
                            <form action="{{ route('panier.supprimer', $item->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-danger btn-sm">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

            <form action="{{ route('panier.vider') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-warning mb-3">Vider le panier</button>
            </form>
        </div>

        <div class="row justify-content-end mt-4">
            <div class="col-sm-8 col-md-6 col-lg-5">
                <div class="bg-light rounded p-4">
                    <h4 class="mb-3">Résumé du panier</h4>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Sous-total :</span>
                        <span>{{ number_format($total, 0, ',', ' ') }} FCFA</span>
                    </div>
                    <div class="d-flex justify-content-between mb-2">
                        <span>Livraison :</span>
                        <span>Gratuite</span>
                    </div>
                    <hr>
                    <div class="d-flex justify-content-between mb-3">
                        <strong>Total :</strong>
                        <strong>{{ number_format($total, 0, ',', ' ') }} FCFA</strong>
                    </div>
                    <a href="{{ route('checkout') }}" class="btn btn-primary w-100 py-3 text-uppercase">
                        Passer à la commande
                    </a>
                </div>
            </div>
        </div>

        @else
            <p class="text-center">Votre panier est vide.</p>
        @endif

    </div>
</div>
<!-- Cart Page End -->

@endsection
