@extends('layouts.app')

@section('top')
@endsection

@section('content')


  <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6 wow fadeInUp" data-wow-delay="0.1s">Shop Page</h1>
            <ol class="breadcrumb justify-content-center mb-0 wow fadeInUp" data-wow-delay="0.3s">
                <li class="breadcrumb-item"><a href="#">Home</a></li>
                <li class="breadcrumb-item"><a href="#">Pages</a></li>
                <li class="breadcrumb-item active text-white">Shop</li>
            </ol>
        </div>
        <!-- Single Page Header End -->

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
                                <p class="text-muted mb-3">Trouvez les meilleurs caméra pour vous!</p>
                                <h3 class="text-primary">Smart caméra</h3>
                                <h1 class="display-3 text-secondary mb-0"> -<span
                                        class="text-primary fw-normal">40%</span></h1>
                            </div>
                            <img src="img/product-1.png" class="img-fluid" alt="">
                        </a>
                    </div>
                    <div class="col-lg-6 wow fadeInRight" data-wow-delay="0.3s">
                        <a href="#" class="d-flex align-items-center justify-content-between border bg-white rounded p-4">
                            <div>
                                <p class="text-muted mb-3">Trouvez les meilleurs Whatches!</p>
                                <h3 class="text-primary">Smart Whatch</h3>
                                <h1 class="display-3 text-secondary mb-0">-<span
                                        class="text-primary fw-normal">20% </span></h1>
                            </div>
                            <img src="img/product-2.png" class="img-fluid" alt="">
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Products Offer End -->


        <!-- Shop Page Start -->
        <div class="container-fluid shop py-5">
            <div class="container py-5">
                <div class="row g-4">
                    <div class="col-lg-3 wow fadeInUp" data-wow-delay="0.1s">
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
                        <div class="price mb-4">
                            <h4 class="mb-2">Price</h4>
                            <form action="{{ route('produits.filtrer') }}" method="GET">
                                <input type="range" class="form-range w-100" id="rangeInput" name="max_price" min="0" max="500"
                                    value="{{ request('max_price', 500) }}" oninput="amount.value=rangeInput.value">
                                <output id="amount" name="amount" for="rangeInput">{{ request('max_price', 500) }}</output>
                                <button type="submit" class="btn btn-primary btn-sm mt-2">Filtrer</button>
                            </form>

                        </div>


                        <div class="product-color mb-3">
                            <h4>Select By Color</h4>
                            <ul class="list-unstyled">
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                            Gold</a>
                                        <span>(1)</span>
                                    </div>`
                                </li>
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                            Green</a>
                                        <span>(1)</span>
                                    </div>
                                </li>
                                <li>
                                    <div class="product-color-item">
                                        <a href="#" class="text-dark"><i class="fas fa-apple-alt text-secondary me-2"></i>
                                            White</a>
                                        <span>(1)</span>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <div class="additional-product mb-4">
                            <h4>Additional Products</h4>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-1" name="Categories-1" value="Beverages">
                                <label for="Categories-1" class="text-dark"> Accessories</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-2" name="Categories-1" value="Beverages">
                                <label for="Categories-2" class="text-dark"> Electronics & Computer</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-3" name="Categories-1" value="Beverages">
                                <label for="Categories-3" class="text-dark"> Laptops & Desktops</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-4" name="Categories-1" value="Beverages">
                                <label for="Categories-4" class="text-dark"> Mobiles & Tablets</label>
                            </div>
                            <div class="additional-product-item">
                                <input type="radio" class="me-2" id="Categories-5" name="Categories-1" value="Beverages">
                                <label for="Categories-5" class="text-dark"> SmartPhone & Smart TV</label>
                            </div>
                        </div>
                        <div class="featured-product mb-4">
                            <h4 class="mb-3">Featured products</h4>
                            <div class="featured-product-item">
                                <div class="rounded me-4" style="width: 100px; height: 100px;">
                                    <img src="img/product-3.png" class="img-fluid rounded" alt="Image">
                                </div>
                                <div>
                                    <h6 class="mb-2">SmartPhone</h6>
                                    <div class="d-flex mb-2">
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <h5 class="fw-bold me-2">2.99 $</h5>
                                        <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-product-item">
                                <div class="rounded me-4" style="width: 100px; height: 100px;">
                                    <img src="img/product-4.png" class="img-fluid rounded" alt="Image">
                                </div>
                                <div>
                                    <h6 class="mb-2">Smart Camera</h6>
                                    <div class="d-flex mb-2">
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <h5 class="fw-bold me-2">2.99 $</h5>
                                        <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="featured-product-item">
                                <div class="rounded me-4" style="width: 100px; height: 100px;">
                                    <img src="img/product-5.png" class="img-fluid rounded" alt="Image">
                                </div>
                                <div>
                                    <h6 class="mb-2">Camera Leance</h6>
                                    <div class="d-flex mb-2">
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star text-secondary"></i>
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="d-flex mb-2">
                                        <h5 class="fw-bold me-2">2.99 $</h5>
                                        <h5 class="text-danger text-decoration-line-through">4.11 $</h5>
                                    </div>
                                </div>
                            </div>
                            <div class="d-flex justify-content-center my-4">
                                <a href="#" class="btn btn-primary px-4 py-3 rounded-pill w-100">Vew More</a>
                            </div>
                        </div>
                        <a href="#">
                            <div class="position-relative">
                                <img src="img/product-banner-2.jpg" class="img-fluid w-100 rounded" alt="Image">
                                <div class="text-center position-absolute d-flex flex-column align-items-center justify-content-center rounded p-4"
                                    style="width: 100%; height: 100%; top: 0; right: 0; background: rgba(242, 139, 0, 0.3);">
                                    <h5 class="display-6 text-primary">SALE</h5>
                                    <h4 class="text-secondary">Get UP To 50% Off</h4>
                                    <a href="#" class="btn btn-primary rounded-pill px-4">Shop Now</a>
                                </div>
                            </div>
                        </a>
                        <div class="product-tags py-4">
                            <h4 class="mb-3">PRODUCT TAGS</h4>
                            <div class="product-tags-items bg-light rounded p-3">
                                <a href="#" class="border rounded py-1 px-2 mb-2">New</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">brand</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">black</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">white</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">tablats</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">phone</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">camera</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">drone</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">talevision</a>
                                <a href="#" class="border rounded py-1 px-2 mb-2">slaes</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-9 wow fadeInUp" data-wow-delay="0.1s">
                        <div class="rounded mb-4 position-relative">
                            <img src="img/product-banner-3.jpg" class="img-fluid rounded w-100" style="height: 250px;"
                                alt="Image">
                            <div class="position-absolute rounded d-flex flex-column align-items-center justify-content-center text-center"
                                style="width: 100%; height: 250px; top: 0; left: 0; background: rgba(242, 139, 0, 0.3);">
                                <h4 class="display-5 text-primary">SALE</h4>
                                <h3 class="display-4 text-white mb-4">Get UP To 50% Off</h3>
                                <a href="#" class="btn btn-primary rounded-pill">Shop Now</a>
                            </div>
                        </div>
                        <div class="row g-4">
                            <div class="col-xl-7">
                                <div class="input-group w-100 mx-auto d-flex">
                                    <input type="search" class="form-control p-3" placeholder="keywords"
                                        aria-describedby="search-icon-1">
                                    <span id="search-icon-1" class="input-group-text p-3"><i
                                            class="fa fa-search"></i></span>
                                </div>
                            </div>
                            <div class="col-xl-3 text-end">
                                <div class="bg-light ps-3 py-3 rounded d-flex justify-content-between">
                                    <label for="electronics">Sort By:</label>
                                    <select id="electronics" name="electronicslist"
                                        class="border-0 form-select-sm bg-light me-3" form="electronicsform">
                                        <option value="volvo">Default Sorting</option>
                                        <option value="volv">Nothing</option>
                                        <option value="sab">Popularity</option>
                                        <option value="saab">Newness</option>
                                        <option value="opel">Average Rating</option>
                                        <option value="audio">Low to high</option>
                                        <option value="audi">High to low</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-4 col-xl-2">
                                <ul class="nav nav-pills d-inline-flex text-center py-2 px-2 rounded bg-light mb-4">
                                    <li class="nav-item me-4">
                                        <a class="bg-light" data-bs-toggle="pill" href="#tab-5">
                                            <i class="fas fa-th fa-3x text-primary"></i>
                                        </a>
                                    </li>
                                    <li class="nav-item">
                                        <a class="bg-light" data-bs-toggle="pill" href="#tab-6">
                                            <i class="fas fa-bars fa-3x text-primary"></i>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                        <div class="container-fluid product py-5">
                            <div class="container py-5">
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
                                                        <button type="submit"
                                                        class="btn btn-primary rounded-pill px-4 py-2 position-relative"
                                                        style="z-index: 10;">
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
                                 <!-- 🔢 Pagination -->
                                <div class="d-flex justify-content-center mt-4">
                                    {{ $produits->links() }}
                                </div>
                    </div>
                            </div>
                        </div>

                </div>
            </div>
        </div>
        <!-- Shop Page End -->

        <!-- Product Banner Start -->
        <div class="container-fluid py-5">
            <div class="container pb-5">
                <div class="row g-4">
                    <div class="col-lg-6 wow fadeInLeft" data-wow-delay="0.1s">
                        <a href="#">
                            <div class="bg-primary rounded position-relative">
                                <img src="img/product-banner.jpg" class="img-fluid w-100 rounded" alt="">
                                <div class="position-absolute top-0 start-0 w-100 h-100 d-flex flex-column justify-content-center rounded p-4"
                                    style="background: rgba(255, 255, 255, 0.5);">
                                    <h3 class="display-5 text-primary">EOS Rebel <br> <span>T7i Kit</span></h3>
                                    <p class="fs-4 text-muted">$899.99</p>
                                    <a href="#" class="btn btn-primary rounded-pill align-self-start py-2 px-4">Shop Now</a>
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
                                    <a href="#" class="btn btn-secondary rounded-pill align-self-center py-2 px-4">Shop
                                        Now</a>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Product Banner End -->
        @endsection






