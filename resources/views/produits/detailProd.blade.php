@extends('layouts.app')
@section('top')
@endsection
@section('content')

    <!-- Single Page Header start -->
    <div class="container-fluid page-header py-5">
        <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Single Product</h1>
        <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="#">Home</a></li>
            <li class="breadcrumb-item"><a href="#">Pages</a></li>
            <li class="breadcrumb-item active text-white">Single Product</li>
        </ol>
    </div>
    <!-- Single Page Header End -->


    <!-- Single Products Start -->
    <div class="container-fluid shop">
        <div class="container py-5">
            <div class="row g-4">
                <div class="col-lg-5 col-xl-3 wow fadeInUp" data-wow-delay="0.1s">
                    <form action="{{ route('search') }}" method="GET">
                        <div class="input-group w-100 mx-auto d-flex mb-4">
                            <input type="search" name="query" class="form-control p-3" placeholder="Rechercher un produit">
                            <button class="input-group-text p-3"><i class="fa fa-search"></i></button>
                        </div>
                    </form>

                    <div class="product-categories mb-4">
                        <h4>Products Categories</h4>
                        <ul class="list-unstyled">
                            @foreach($categories as $categorie)
                                <li>
                                <div class="categories-item">
                                    <a href="{{ route('categorie.show', $categorie->id) }}" class="text-dark">
                                        <i class="fas fa-apple-alt text-secondary me-2"></i>{{ $categorie->nom }}
                                    </a>
                                    <span>({{ $categorie->produits_count ?? 0 }})</span>
                                </div>
                                </li>
                            @endforeach
                        </ul>
                     </div>
                    <div class="additional-product mb-4">
                        <h4>Select By Color</h4>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-1" name="Categories-1" value="Beverages">
                            <label for="Categories-1" class="text-dark"> Gold</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-2" name="Categories-1" value="Beverages">
                            <label for="Categories-2" class="text-dark"> Green</label>
                        </div>
                        <div class="additional-product-item">
                            <input type="radio" class="me-2" id="Categories-3" name="Categories-1" value="Beverages">
                            <label for="Categories-3" class="text-dark"> White</label>
                        </div>
                    </div>
                </div>
                <div class="col-lg-7 col-xl-9 wow fadeInUp" data-wow-delay="0.1s">
                    <div class="row g-4 single-product">
                        <div class="col-xl-6">
                            <div class="single-carousel owl-carousel">

                                <div class="single-item"
                                <div class="single-item" data-dot="<img class='img-fluid' src='{{ asset('storage/' . $produit->image) }}' alt='{{ $produit->image }}'>">
                                    <div class="single-inner bg-light rounded">
                                        <img src="{{ asset('storage/' . $produit->image) }}" class="img-fluid rounded" alt="Image">
                                    </div>
                                </div>
                                @foreach(explode(',',$produit->images) as $image)
                                <div class="single-item"
                                    data-dot="<img class='img-fluid' src='{{ asset('storage/' . $produit->image) }}' alt=''>">
                                    <div class="single-inner bg-light rounded">
                                        <img src="{{ asset('storage/' . $produit->image) }}" class="img-fluid rounded" alt="Image">
                                    </div>
                                </div>
                                @endforeach

                            </div>
                        </div>
                        <div class="col-xl-6">
                            <h4 class="fw-bold mb-3">{{$produit->nom}}</h4>
                            <p class="mb-3">Category: {{ $produit->categorie->nom ?? 'Sans catégorie' }}</p>
                            <h5 class="fw-bold mb-3">{{$produit->prix}}</h5>
                            <div class="d-flex mb-4">
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star text-secondary"></i>
                                <i class="fa fa-star"></i>
                            </div>
                            <div class="d-flex flex-column mb-3">
                                <small>Produit N/A</small>
                                <small>Disponible: <strong class="text-primary">{{ $produit->quantite ?? 0 }}</strong></small>
                            </div>
                            <p>
                                {{ $produit->description ?? 'Aucune description disponible.' }}
                            </p>
                            <div class="input-group quantity mb-5" style="width: 100px;">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-minus rounded-circle bg-light border"
                                    @if($produit->quantite <= 0) disabled @endif>
                                <i class="fa fa-minus"></i>
                            </button>
                                </div>
                                <input type="text" class="form-control form-control-sm text-center border-0" value="1">
                                <div class="input-group-btn">
                                    <button class="btn btn-sm btn-plus rounded-circle bg-light border"
                                    @if($produit->quantite <= 0) disabled @endif>
                                <i class="fa fa-plus"></i>
                            </button>
                                </div>
                            </div>
                            <form action="{{ route('panier.ajouter', $produit->id ) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-primary border border-secondary rounded-pill px-4 py-2 mb-4 text-white"
                                        data-id="{{ $produit->id }}"
                                        @if($produit->quantite <= 0) disabled @endif>
                                    <i class="fa fa-shopping-bag me-2"></i> Ajouter au panier
                                </button>
                            </form>


                        </div>
                        <div hidden class="col-lg-12">
                            <nav>
                                <div class="nav nav-tabs mb-3">
                                    <button class="nav-link active border-white border-bottom-0" type="button"
                                        role="tab" id="nav-about-tab" data-bs-toggle="tab" data-bs-target="#nav-about"
                                        aria-controls="nav-about" aria-selected="true">Description</button>
                                    <button class="nav-link border-white border-bottom-0" type="button" role="tab"
                                        id="nav-mission-tab" data-bs-toggle="tab" data-bs-target="#nav-mission"
                                        aria-controls="nav-mission" aria-selected="false">Reviews</button>
                                </div>
                            </nav>
                            <div class="tab-content mb-5">
                                <div class="tab-pane active" id="nav-about" role="tabpanel"
                                    aria-labelledby="nav-about-tab">
                                    <p class="text-dark">
                                        {{ $produit->description ?? 'Aucune description disponible.' }}
                                    </p>

                                </div>
                                <div class="tab-pane" id="nav-mission" role="tabpanel"
                                    aria-labelledby="nav-mission-tab">
                                    <div class="d-flex">
                                        <img src="img/avatar.jpg" class="img-fluid rounded-circle p-3"
                                            style="width: 100px; height: 100px;" alt="">
                                        <div class="">
                                            <p class="mb-2" style="font-size: 14px;">April 12, 2024</p>
                                            <div class="d-flex justify-content-between">
                                                <h5>Jason Smith</h5>
                                                <div class="d-flex mb-3">
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                            <p>The generated Lorem Ipsum is therefore always free from repetition
                                                injected humour, or non-characteristic
                                                words etc. Susp endisse ultricies nisi vel quam suscipit </p>
                                        </div>
                                    </div>
                                    <div class="d-flex">
                                        <img src="img/avatar.jpg" class="img-fluid rounded-circle p-3"
                                            style="width: 100px; height: 100px;" alt="">
                                        <div class="">
                                            <p class="mb-2" style="font-size: 14px;">April 12, 2024</p>
                                            <div class="d-flex justify-content-between">
                                                <h5>Sam Peters</h5>
                                                <div class="d-flex mb-3">
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star text-secondary"></i>
                                                    <i class="fa fa-star"></i>
                                                    <i class="fa fa-star"></i>
                                                </div>
                                            </div>
                                            <p class="text-dark">The generated Lorem Ipsum is therefore always free from
                                                repetition injected humour, or non-characteristic
                                                words etc. Susp endisse ultricies nisi vel quam suscipit </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane" id="nav-vision" role="tabpanel">
                                    <p class="text-dark">Tempor erat elitr rebum at clita. Diam dolor diam ipsum et
                                        tempor sit. Aliqu diam
                                        amet diam et eos labore. 3</p>
                                    <p class="mb-0">Diam dolor diam ipsum et tempor sit. Aliqu diam amet diam et eos
                                        labore.
                                        Clita erat ipsum et lorem et sit</p>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Single Products End -->

    <!-- Related Product Start -->
    <div class="container-fluid related-product">
        <div class="container">
            <div class="mx-auto text-center pb-5" style="max-width: 700px;">
                <h4 class="text-primary mb-4 border-bottom border-primary border-2 d-inline-block p-2 title-border-radius wow fadeInUp"
                    data-wow-delay="0.1s">Produits similaires</h4>
                <p class="wow fadeInUp" data-wow-delay="0.2s">
                    Découvrez une sélection de produits de qualité soigneusement choisis pour vous.
                </p>
            </div>

            @php
                $produitsimilaires = App\Models\Produit::where('categorie_id', $produit->categorie_id)
                                          ->where('id', '!=', $produit->id)
                                          ->take(6)
                                          ->get();
            @endphp

            <div class="related-carousel owl-carousel pt-4">

                @forelse ($produitsimilaires as $produit)
                    <div class="related-item rounded">
                        <div class="related-item-inner border rounded">
                            <div class="related-item-inner-item">
                                <img src="{{ asset('storage/' . $produit->image) }}" class="img-fluid w-100 rounded-top" alt="{{ $produit->nom }}">
                                @if($produit->is_new)
                                    <div class="related-new">Nouveau</div>
                                @endif
                                <div class="related-details">
                                    <a href="{{ route('achat', $produit->id) }}"><i class="fa fa-eye fa-1x"></i></a>
                                </div>
                            </div>

                            <div class="text-center rounded-bottom p-4">
                                <a href="{{ route('categorie.show', $produit->categorie->id ?? '#') }}" class="d-block mb-2">
                                    {{ $produit->categorie->nom ?? 'Produit' }}
                                </a>
                                <a href="{{ route('produits', $produit->id) }}" class="d-block h4">
                                    {{ $produit->nom }}
                                </a>
                                @if($produit->ancien_prix)
                                    <del class="me-2 fs-5">{{ number_format($produit->ancien_prix, 0, ',', ' ') }} F</del>
                                @endif
                                <span class="text-primary fs-5">{{ number_format($produit->prix, 0, ',', ' ') }} F</span>
                            </div>
                        </div>

                        <div class="related-item-add border border-top-0 rounded-bottom text-center p-4 pt-0">
                            <a href="{{ route('panier.ajouter', $produit->id) }}"
                            class="btn btn-primary border-secondary rounded-pill py-2 px-4 mb-4">
                                <i class="fas fa-shopping-cart me-2"></i> Ajouter au panier
                            </a>

                            <div class="d-flex justify-content-between align-items-center">
                                <div class="d-flex">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fas fa-star {{ $i <= $produit->note ? 'text-primary' : '' }}"></i>
                                    @endfor
                                </div>
                                <div class="d-flex">
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-3">
                                        <span class="rounded-circle btn-sm-square border">
                                            <i class="fas fa-random"></i>
                                        </span>
                                    </a>
                                    <a href="#" class="text-primary d-flex align-items-center justify-content-center me-0">
                                        <span class="rounded-circle btn-sm-square border">
                                            <i class="fas fa-heart"></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p>Aucun produit lié pour le moment.</p>
                @endforelse

            </div>
        </div>
    </div>


    <!-- Related Product End -->

  @endsection