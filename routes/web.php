<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AccueilController;
use App\Http\Controllers\AdminCommandeController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\Usercontroller;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategorieController;
use App\http\Controllers\BrandController;
use App\http\Controllers\ShopController;
use App\Http\Middleware\AdminMiddleware;
use App\Http\Controllers\AdminController;

use App\Http\Controllers\PanierController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\SlideController;






// Groupe protégé par authentification
Route::middleware('auth')->group(function () {
    // Dashboard déjà présent
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Routes Profil
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});




//route pour la page d acceuil
Route::get('/', [AccueilController::class, 'welcome']);
Route::get('/accueil', [AccueilController::class, 'welcome'])->name('accueil');
//Route pour les pages  clients
Route::get('/Shop',[ShopController::class,'achat'])->name('achat');
Route::get('/produits/detailProd/{id}',[ShopController::class,'detail'])->name('detailProd');
Route::get('/categorie/{id}', [CategorieController::class, 'show'])->name('categorie.show');





// 🛒 Routes du PANIER
Route::get('/panier', [PanierController::class, 'index'])->name('panier.index');
Route::post('/panier/ajouter/{id}', [PanierController::class, 'ajouter'])->name('panier.ajouter');
Route::post('/panier/supprimer/{id}', [PanierController::class, 'supprimer'])->name('panier.supprimer');
Route::post('/panier/vider', [PanierController::class, 'vider'])->name('panier.vider');
Route::post('/panier/incrementer/{id}', [PanierController::class, 'incrementer'])->name('panier.incrementer');
Route::post('/panier/decrementer/{id}', [PanierController::class, 'decrementer'])->name('panier.decrementer');
Route::get('/checkout', [PanierController::class, 'checkout'])->name('checkout');



//🧾 Routes des COMMANDES
Route::get('/commandes', [CommandeController::class, 'index'])->name('commandes.index');
Route::post('/commandes', [CommandeController::class, 'store'])->name('commandes.store');
Route::get('/commandes/{id}', [CommandeController::class, 'show'])->name('commandes.show');

//route recherche et filtre
Route::get('/search', [ShopController::class, 'search'])->name('search');
Route::get('/produits/filtrer', [ProduitController::class, 'filtrer'])->name('produits.filtrer');



//route contacte

Route::get('/contact', [ContactController::class, 'index'])->name('contact');









Route::middleware(['auth', AdminMiddleware::class])->group(function () {
Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    //route pour la page produit  Partie Admin
Route::get('/produits', [ProduitController::class, 'listeProd'])->name('produits');
Route::get('/create/produits', [ProduitController::class, 'createProd'])->name('create');
Route::post('/add/produit', [ProduitController::class, 'addProd'])->name('saveprod');
Route::get('/edit/produit/{produit}',[ProduitController::class,'edit'])->name('edit');
Route::put('/update_prod/{produit}',[ProduitController::class,'update_prod'])->name('update');
Route::delete('/produits/{id}', [ProduitController::class, 'deleteProd'])->name('produits.delete');

//Route categorie Partie Admin
Route::get('/categories/liste', [CategorieController::class, 'liste'])->name('categories.liste');
Route::get('/categories/create', [CategorieController::class, 'create'])->name('categories.create');
Route::post('/categories', [CategorieController::class, 'store'])->name('categories.store');
Route::get('/categories/edit/{id}', [CategorieController::class, 'editcat'])->name('categories.edit');
Route::put('/categories/update/{id}', [CategorieController::class, 'updatecat'])->name('categories.update');
Route::delete('/categories/{id}', [ProduitController::class, 'destroy'])->name('categories.destroy');



//Route Brand Partie Admin
Route::get('/brand/brand',[BrandController::class,'index'])->name('brands.index');
Route::get('/brand/create',[BrandController::class,'create'])->name('brands.create');
Route::post('/brand',[BrandController::class,'store'])->name('brands.store');
Route::get('/brand/edit/{id}',[BrandController::class,'edit'])->name('brands.edit');
Route::put('/brand/update/{id}',[BrandController::class,'update'])->name('brands.update');
Route::get('/brand/delete/{id}',[BrandController::class,'destroy'])->name('brands.delete');


//routye slides
Route::get('slides', [SlideController::class, 'index'])->name('slides.index');
Route::get('slides/create', [SlideController::class, 'create'])->name('slides.create');
Route::post('slides', [SlideController::class, 'store'])->name('slides.store');
Route::get('slides/{slide}/edit', [SlideController::class, 'edit'])->name('slides.edit');
Route::put('slides/{slide}', [SlideController::class, 'update'])->name('slides.update');
Route::delete('slides/{slide}', [SlideController::class, 'destroy'])->name('slides.destroy');

Route::get('/admin/commandes', [AdminCommandeController::class, 'index'])->name('admin.commandes.index');
Route::get('/admin/commandes/{id}', [AdminCommandeController::class, 'show'])->name('admin.commandes.show');
Route::post('/admin/commandes/{id}/status', [AdminCommandeController::class, 'updateStatus'])->name('admin.commandes.updateStatus');
Route::delete('/admin/commandes/{id}', [AdminCommandeController::class, 'destroy'])->name('admin.commandes.destroy');


});






require __DIR__.'/auth.php';
