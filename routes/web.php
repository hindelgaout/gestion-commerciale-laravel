
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'accueil'])->name('accueil');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::get('/produit', [PageController::class, 'produit'])->name('produit');
Route::get('/produit/{id}', [PageController::class, 'detailProduit'])->name('produit.detail');
Route::get('/fournisseurs', [PageController::class, 'fournisseurs'])->name('fournisseurs');
Route::get('/articles', [PageController::class, 'articles'])->name('articles');
Route::get('/clients', [PageController::class, 'clients'])->name('clients');
Route::get('/commandes', [PageController::class, 'commandes'])->name('commandes');

Route::get('/delete-fournisseur/{id}', [PageController::class, 'deleteFournisseur'])->name('delete-fournissur');
