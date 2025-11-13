@extends('layouts.app')
@section('content')
@php
    $slides = App\Models\Slide::where('status', true)->get();
@endphp
    <!-- Carousel Start -->
    <div class="container-fluid carousel bg-light px-0">
        <div class="row g-0 justify-content-end">
            <div class="col-12 col-lg-7 col-xl-9">
                <div class="header-carousel owl-carousel bg-light py-5">

                    {{-- ✅ Boucle dynamique sur les slides --}}
                    @foreach ($slides as $slide)
                        <div class="row g-0 header-carousel-item align-items-center">
                            <div class="col-xl-6 carousel-img wow fadeInLeft" data-wow-delay="0.1s">
                                <img src="{{ asset('storage/' . $slide->img) }}"
                                     class="img-fluid w-100"
                                     alt="{{ $slide->img ?? 'Slide image' }}">
                            </div>

                            <div class="col-xl-6 carousel-content p-4">
                                @if($slide->title1)
                                    <h4 class="text-uppercase fw-bold mb-4 wow fadeInRight"
                                        data-wow-delay="0.1s"
                                        style="letter-spacing: 3px;">
                                        {{ $slide->title2 }}
                                    </h4>
                                @endif

                                <h1 class="display-3 text-capitalize mb-4 wow fadeInRight"
                                    data-wow-delay="0.3s">
                                    {{ $slide->title3 }}
                                </h1>


                                @if($slide->lien)
                                    <a href="{{ $slide->lien }}"
                                       class="btn btn-primary rounded-pill py-3 px-5 wow fadeInRight"
                                       data-wow-delay="0.7s">
                                       {{ $slide->text_lien }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- ✅ Bannière latérale (facultative) --}}
            <div class="col-12 col-lg-5 col-xl-3 wow fadeInRight" data-wow-delay="0.1s">
                <div class="carousel-header-banner h-100">
                    <img src="{{ asset('storage/img/achat.jpg') }}"
                         class="img-fluid w-100 h-100"
                         style="object-fit: cover;" alt="Image">
                    <div class="carousel-banner-offer">
                        <p class="bg-primary text-white rounded fs-5 py-2 px-4 mb-0 me-3">choppez a bas prix</p>
                        <p class="text-primary fs-5 fw-bold mb-0"> Offre Special</p>
                    </div>
                    <div class="carousel-banner">
                        <a href="{{ route('achat') }}" class="btn btn-primary rounded-pill py-2 px-4">
                            <i class="fas fa-shopping-cart me-2"></i> Catalogue
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Carousel End -->

    <!-- Searvices Start -->
    <div class="container-fluid px-0">
        <div class="row g-0">
            <div class="col-6 col-md-4 col-lg-2 border-start border-end wow fadeInUp" data-wow-delay="0.1s">
                <div class="p-4">
                    <div class="d-inline-flex align-items-center">
                        <i class="fa fa-sync-alt fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Retour gratuit</h6>
                            <p class="mb-0">Retour garanti jusqu’à 30 jours !</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.2s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fab fa-telegram-plane fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Livraison gratuite</h6>
                            <p class="mb-0">Livraison offerte sur tous les produits</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.3s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-life-ring fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Assistance 24h/24</h6>
                            <p class="mb-0">Service client disponible en continu</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.4s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-credit-card fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Carte cadeau offerte</h6>
                            <p class="mb-0">Recevez une carte cadeau dès 50000 fcfa d’achat</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.5s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-lock fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Paiement sécurisé</h6>
                            <p class="mb-0">Nous protégeons vos informations</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6 col-md-4 col-lg-2 border-end wow fadeInUp" data-wow-delay="0.6s">
                <div class="p-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-blog fa-2x text-primary"></i>
                        <div class="ms-4">
                            <h6 class="text-uppercase mb-2">Service en ligne</h6>
                            <p class="mb-0">Assistance et retours gratuits sous 30 jours</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Searvices End -->

    <!-- Products Offer Start -->
    <div class="container-fluid bg-light py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.2s">
                    <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">Trouvez les meilleurs produits ici!</p>
                            <h3 class="text-primary">HP EliteBook</h3>
                            <h1 class="display-3 text-secondary mb-0">40% <span
                                    class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="{{ asset('storage/img/ordinateur-hp (1).jpg') }}" class="img-fluid" alt="">
                    </a>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                    <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                        <div>
                            <p class="text-muted mb-3">Trouivez les meilleur watch pour vous!</p>
                            <h3 class="text-primary">Smart Whatch</h3>
                            <h1 class="display-3 text-secondary mb-0">20% <span
                                    class="text-primary fw-normal">Off</span></h1>
                        </div>
                        <img src="img/product-2.png" class="img-fluid" alt="">
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Products Offer End -->


    <!-- Our Products Start -->


    <div class="container-fluid product py-5">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-4 text-start wow fadeInLeft" data-wow-delay="0.1s">
                    <h1>Nos Produits</h1>
                </div>
            </div>

            <div class="row g-4">
                @foreach ($produits as $produit)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <!-- ✅ position-relative obligatoire -->

                        <div class="card h-100 position-relative shadow-sm border-0 overflow-hidden">                            <!-- ✅ Badge “Nouveau” -->
                        <span class="badge bg-primary text-white position-absolute top-0 start-0 m-2 px-3 py-2 rounded-pill">
                            Nouveau
                        </span>

                            <img src="{{ asset('storage/' . $produit->image) }}"
                            class="card-img-top zoom-img-hover"
                                 alt="{{ $produit->nom }}"
                                 style="height: 250px; object-fit: cover;">

                            <div class="card-body text-center">
                                <h6 class="text-muted mb-1">
                                    {{ $produit->categorie->nom ?? 'Sans catégorie' }}
                                </h6>
                                <h5 class="card-title mb-2">{{ $produit->nom }}</h5>
                                <p class="text-muted mb-1">
                                    <strong>Marque :</strong> {{ $produit->brand->nom ?? 'Non spécifiée' }}
                                </p>
                                <div>
                                    <del class="text-muted me-2">
                                        {{ number_format($produit->prix + 20000, 0, ',', ' ') }} FCFA
                                    </del>
                                    <span class="text-primary fw-bold">
                                        {{ number_format($produit->prix, 0, ',', ' ') }} FCFA
                                    </span>
                                </div>
                            </div>

                            <div class="card-footer bg-white border-0 text-center pb-4">
                                <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 position-relative" style="z-index:2;">
                                        <i class="fa fa-shopping-bag me-2"></i> Ajouter au panier
                                    </button>

                                </form>
                            </div>

                            <!-- ✅ Lien invisible couvrant toute la carte -->
                            <a href="{{ route('detailProd', $produit->id) }}" class="stretched-link"></a>
                        </div>
                    </div>
                @endforeach
            </div>

     </div>

    </div>

    <!-- Our Products End -->

    <!-- Product Banner Start -->
    <div class="container-fluid py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                    <a href="#">
                        <div class="bg-primary rounded position-relative">
                            <img src="img/product-banner.jpg" class="img-fluid w-100 rounded" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                style="background: rgba(255, 255, 255, 0.5);">
                                <h3 class="display-5 text-primary">EOS Rebel <br> <span>T7i Kit</span></h3>
                                <p class="fs-4 text-muted">$899.99</p>
                                <a href="{{route('achat')}}" class="btn btn-primary rounded-pill align-self-start py-2 px-4">Shop Now</a>
                            </div>
                        </div>
                    </a>
                </div>
                <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.2s">
                    <a href="#">
                        <div class="text-center bg-primary rounded position-relative">
                            <img src="img/product-banner-2.jpg" class="img-fluid w-100" alt="">
                            <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                style="background: rgba(242, 139, 0, 0.5);">
                                <h2 class="display-2 text-secondary">SALE</h2>
                                <h4 class="display-5 text-white mb-4">Get UP To 50% Off</h4>
                                <a href="{{route('achat')}}" class="btn btn-secondary rounded-pill align-self-center py-2 px-4">Shop Now</a>
                            </div>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- Product Banner End -->

    <!-- Product List Start -->
    <div class="container-fluid products productList overflow-hidden">
        <div class="container products-mini py-5">
            <div class="mx-auto text-center mb-5" style="max-width: 900px;">
                <h4 class="text-primary border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Produits</h4>
                <h1 class="mb-0 display-3 wow fadeInUp" data-wow-delay="0.3s">Tous Produits Detail</h1>
            </div>

            <div class="productList-carousel owl-carousel pt-4 wow fadeInUp" data-wow-delay="0.3s">
                @foreach($produits as $produit)
                    <div class="productImg-item products-mini-item border">
                        <div class="row g-0">
                            <div class="col-5">
                                <div class="products-mini-img border-end h-100">
                                    <img src="{{ asset('storage/' . $produit->image) }}" class="img-fluid w-100 h-100" alt="{{ $produit->nom }}">
                                    <div class="products-mini-icon rounded-circle bg-primary">
                                        <a href="{{ route('detailProd', $produit->id) }}"><i class="fa fa-eye fa-1x text-white"></i></a>
                                    </div>
                                </div>
                            </div>

                            <div class="col-7">
                                <div class="products-mini-content p-3">
                                    <a href="#" class="d-block mb-2">{{ $produit->categorie->nom ?? 'Non classé' }}</a>
                                    <a href="{{ route('detailProd', $produit->id) }}" class="d-block h4">{{ $produit->nom }}</a>
                                    @if($produit->ancien_prix)
                                        <del class="me-2 fs-5">{{ number_format($produit->ancien_prix, 0, ',', ' ') }} FCFA</del>
                                    @endif
                                    <span class="text-primary fs-5">{{ number_format($produit->prix, 0, ',', ' ') }} FCFA</span>
                                </div>
                            </div>
                        </div>

                        <div class="products-mini-add border p-3">
                            <form action="{{ route('panier.ajouter', $produit->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary rounded-pill px-4 py-2 position-relative" style="z-index:2;">
                                    <i class="fa fa-shopping-bag me-2"></i> Ajouter au panier
                                </button>

                            </form>
                            <div class="d-flex">
                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                    <span class="rounded-circle btn-sm-square border"><i class="fas fa-random"></i></span>
                                </a>
                                <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0">
                                    <span class="rounded-circle btn-sm-square border"><i class="fas fa-heart"></i></span>
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Product List End -->


    @endsection







