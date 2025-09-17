<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DebugController;
use App\Helpers\PayDunyaHelper;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProduitController;
use App\Http\Controllers\ProjetController;
use App\Http\Controllers\CommandeController;
use App\Http\Controllers\CotisationController;
use App\Http\Controllers\RapportController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ParticipationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\LivraisonController;
use App\Http\Controllers\VenteController;
use App\Http\Controllers\SupportController;
use App\Http\Controllers\InvestissementController;
use App\Http\Controllers\InvestisseurRapportController;
use App\Http\Controllers\Admin\UserValidationController;
use App\Http\Controllers\Admin\AdminProjetController;
use App\Http\Controllers\Admin\AdminActiviteController;
use App\Http\Controllers\Admin\AdminRapportController;
use App\Http\Controllers\Admin\AdminLivraisonController;
use App\Http\Controllers\auth\RegisteredUserController;
use App\Http\Controllers\auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminParticipationController;
use App\Http\Controllers\Admin\AdminCotisationController;

use Illuminate\Support\Facades\Auth;

// Routes d'authentification
Route::post('/login', [AuthenticatedSessionController::class, 'store'])->name('login');
Route::post('/register', [RegisteredUserController::class, 'store'])->name('register');

// Route pour la page publique
Route::get('/about', function () {return view('about');})->name('about');
Route::get('/catalogue', [\App\Http\Controllers\CatalogueController::class, 'index'])->name('catalogue.index');
Route::post('/panier/ajouter/{produit}', [\App\Http\Controllers\CatalogueController::class, 'ajouterPanier'])->name('panier.ajouter');
Route::get('/panier', [CommandeController::class, 'panier'])->name('panier.afficher');
Route::get('/support/create', [SupportController::class, 'create']) ->name('support.create');
Route::post('/support', [SupportController::class, 'store'])->name('support.store');


Route::get('/', function () {
    $user = Auth::user();
    
    if ($user) {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'membre' => view('accueil.membre', compact('user')),
            'client' => view('accueil.client', compact('user')),
            'investisseur' => view('accueil.investisseur', compact('user')),
            default => abort(403),
        };
    }
    
    return view('accueil.public'); // Votre fichier public.blade.php
});

// Tableau de bord
Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin') {
       return redirect()->route('admin.dashboard');
    }

    return match ($user->role) {
        'membre' => view('dashboard.membre'),
        'investisseur' => view('dashboard.investisseur'),
        'client' => view('dashboard.client'),
        default => abort(403),
    };
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth'])->group(function () {
    // Profil utilisateur
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/password', [ProfileController::class, 'updatePassword'])->name('password.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// Ressources protégées par middleware DANS LES CONTRÔLEURS via __construct()
// Tu peux maintenant centraliser les droits directement dans chaque contrôleur

Route::resource('produits', ProduitController::class);

Route::resource('commandes', CommandeController::class)->except(['edit', 'update']);
Route::resource('cotisations', CotisationController::class)->only(['index', 'create', 'store']);
Route::resource('participations', ParticipationController::class)->only(['index', 'create', 'store']);

Route::get('rapports', [RapportController::class, 'index'])->name('rapports.index');
Route::post('rapports/generer', [RapportController::class, 'generer'])->name('rapports.generer');


Route::post('/paiement/{commande}', [PaiementController::class, 'process'])->name('paiement.process');

Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
Route::post('/notifications/{notification}/lire', [NotificationController::class, 'markAsRead'])
    ->name('notifications.markAsRead');


// Membre
Route::middleware(['auth', 'role:membre', 'sous_role:vendeur'])->prefix('membre')->name('membre.')->group(function () {

    // Dashboard membre
    Route::get('/dashboard', function () {
        return view('dashboard.membre');
    })->name('dashboard');

    // Produits
    Route::resource('produits', ProduitController::class);

    // Projets (soumission uniquement)
     Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
        Route::get('/projets/create', [ProjetController::class, 'create'])->name('projets.create');
        Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
        Route::patch('/projets/{id}/desactiver', [ProjetController::class, 'desactiver'])->name('projets.desactiver');

    // Cotisations
    Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisations.index');
    Route::get('/cotisations/create', [CotisationController::class, 'create'])->name('cotisations.create');
    Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisations.store');

    // Participations aux activités
    Route::get('/participations', [ParticipationController::class, 'index'])->name('participations.index');
    Route::get('/participations/create', [ParticipationController::class, 'create'])->name('participations.create');
    Route::post('/participations', [ParticipationController::class, 'store'])->name('participations.store');

    // Génération de rapport
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::post('/rapports/generer', [RapportController::class, 'generer'])->name('rapports.generer');

    // Mise à jour profil



    // Suivi des ventes
    Route::get('/ventes', [VenteController::class, 'index'])->name('ventes.index');


});

// Membre2
Route::middleware(['auth', 'role:membre',])->prefix('membre')->name('membre.')->group(function () {

    // Dashboard membre
    Route::get('/dashboard', function () {
        return view('dashboard.membre');
    })->name('dashboard');

   
    // Projets (soumission uniquement)
     Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
        Route::get('/projets/create', [ProjetController::class, 'create'])->name('projets.create');
        Route::post('/projets', [ProjetController::class, 'store'])->name('projets.store');
        Route::patch('/projets/{id}/desactiver', [ProjetController::class, 'desactiver'])->name('projets.desactiver');


    // Cotisations
    Route::get('/cotisations', [CotisationController::class, 'index'])->name('cotisations.index');
    Route::get('/cotisations/create', [CotisationController::class, 'create'])->name('cotisations.create');
    Route::post('/cotisations', [CotisationController::class, 'store'])->name('cotisations.store');

    // Participations aux activités
    Route::get('/participations', [ParticipationController::class, 'index'])->name('participations.index');
    Route::get('/participations/create', [ParticipationController::class, 'create'])->name('participations.create');
    Route::post('/participations', [ParticipationController::class, 'store'])->name('participations.store');

    // Génération de rapport
    Route::get('/rapports', [RapportController::class, 'index'])->name('rapports.index');
    Route::post('/rapports/generer', [RapportController::class, 'generer'])->name('rapports.generer');

    // Mise à jour profil




});





Route::middleware(['auth'])->group(function () {
    Route::get('rapports/generer', [RapportController::class, 'form'])->name('rapports.generer.form');
    Route::post('rapports/generer', [RapportController::class, 'generer'])->name('rapports.generer');
});

Route::get('/en-attente', function () {
    return view('auth.en_attente');
})->name('en-attente');

// Admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Cotisations - uniquement admin ici
    Route::resource('cotisations', AdminCotisationController::class);

    // Rapports
    // Route pour générer un rapport (POST)
    Route::post('/rapports/generate', [AdminRapportController::class, 'generate'])->name('rapports.generate');
    // Route pour voir le rapport global (GET)
    Route::get('/rapport-global', [AdminRapportController::class, 'global'])->name('rapports.global');

    // Gestion utilisateurs
    Route::prefix('utilisateurs')->group(function () {
        Route::get('/', [UserValidationController::class, 'utilisateursValides'])->name('utilisateurs.index');
        Route::delete('/{user}', [UserValidationController::class, 'supprimer'])->name('utilisateurs.supprimer');
    });

    // Validations utilisateurs
    Route::prefix('validations')->group(function () {
        Route::get('/', [UserValidationController::class, 'index'])->name('validations.index');
        Route::post('/{user}/valider', [UserValidationController::class, 'valider'])->name('validations.valider');
        Route::post('/{user}/bloquer', [UserValidationController::class, 'bloquer'])->name('validations.bloquer');
        Route::delete('/{user}/supprimer', [UserValidationController::class, 'supprimer'])->name('validations.supprimer');
    });

    // Projets
    
    Route::prefix('projets')->group(function () {
        Route::get('/', [AdminProjetController::class, 'index'])->name('projets.index');
        Route::post('/{projet}/valider', [AdminProjetController::class, 'valider'])->name('projets.valider');
        Route::post('/{projet}/rejeter', [AdminProjetController::class, 'rejeter'])->name('projets.rejeter');
        Route::get('/suivi', [AdminProjetController::class, 'projetsValides'])->name('projets.suivi');
        Route::post('/{projet}/desactiver', [AdminProjetController::class, 'desactiver'])->name('projets.desactiver');


    });

    // Activités
    Route::resource('activites', AdminActiviteController::class)->only([
        'index', 'create', 'store', 'edit', 'update', 'destroy'
    ]);

    // Participations
    Route::get('/participations', [AdminParticipationController::class, 'index'])->name('participations.index');

    // Livraisons - version corrigée
   Route::prefix('livraisons')->name('livraisons.')->group(function () {
        Route::get('/', [AdminLivraisonController::class, 'index'])->name('index');
        Route::get('/create/{commande}', [AdminLivraisonController::class, 'create'])->name('create');
        Route::post('/', [AdminLivraisonController::class, 'store'])->name('store');
        Route::get('/{livraison}/edit', [AdminLivraisonController::class, 'edit'])->name('edit');
        Route::put('/{livraison}', [AdminLivraisonController::class, 'update'])->name('update');
        Route::patch('/{livraison}/statut', [AdminLivraisonController::class, 'changerStatut'])->name('changerStatut');
        Route::delete('/{livraison}', [AdminLivraisonController::class, 'destroy'])->name('destroy');
    });



    // Route pour publier une activité
    Route::patch('/activites/{activite}/publier', [AdminActiviteController::class, 'publier'])->name('activites.publier');
});

// Projet - Investisseur
Route::middleware(['auth', 'role:investisseur'])->group(function () {
    //Route::get('/projets', [ProjetController::class, 'index'])->name('projets.index');
    //Route::post('/projets/{projet}/investir', [ProjetController::class, 'investir'])->name('projets.investir');

    Route::get('/investisseur/rapports', [InvestisseurRapportController::class, 'index'])->name('investisseur.rapports.index');
    Route::get('/investisseur/rapport/pdf', [InvestisseurRapportController::class, 'genererPdf'])->name('investisseur.rapport.pdf');


  //  Route::get('/investissements', [\App\Http\Controllers\InvestissementController::class, 'index'])->name('investissements.index');
  //  Route::get('/investissements/{projet}/form', [\App\Http\Controllers\InvestissementController::class, 'investirForm'])->name('investissements.form');
   // Route::post('/investissements/{projet}', [\App\Http\Controllers\InvestissementController::class, 'investir'])->name('investissements.investir');

 // Liste des projets disponibles à financer
    Route::get('/projets', [InvestissementController::class, 'projetsDisponibles'])->name('projets.index');

    // Formulaire pour investir dans un projet
    Route::get('/projets/{projet}/investir', [InvestissementController::class, 'investirForm'])->name('projets.form');

    // Soumettre un investissement
    Route::post('/projets/{projet}/investir', [InvestissementController::class, 'investir'])->name('projets.investir');

    // Liste des investissements réalisés
    Route::get('/investissements', [InvestissementController::class, 'index'])->name('investissements.index');

});

Route::middleware(['auth', 'role:client'])->group(function () {
    Route::post('/panier/valider', [CommandeController::class, 'validerPanier'])->name('panier.valider');
    Route::get('/mes-commandes', [CommandeController::class, 'mesCommandes'])->name('commandes.client');
    Route::get('/mes-livraisons', [LivraisonController::class, 'mesLivraisons'])->name('livraisons.client');
    Route::get('/livraisons/check-update', [LivraisonController::class, 'checkUpdate'])
    ->name('livraisons.check-update');
     Route::post('panier/{id}/maj', [CommandeController::class, 'majQuantite'])->name('panier.maj');
      Route::delete('panier/{produit}/supprimer', [CommandeController::class, 'supprimerDuPanier'])->name('panier.supprimer');
       Route::post('panier/vider', [CommandeController::class, 'viderPanier'])->name('panier.vider');
    
    Route::get('/paiements', [PaiementController::class, 'index'])->name('paiements.index'); // facultatif
    Route::get('/paiement/{commande}/payer', [PaiementController::class, 'payer'])->name('paiement.payer');

Route::get('/paiement/{commande}/form', [PaiementController::class, 'form'])->name('paiement.form');
Route::post('/paiement/{commande}/process', [PaiementController::class, 'process'])->name('paiement.process');

Route::post('/commandes/{commande}/cancel', [CommandeController::class, 'cancel']) ->name('commandes.cancel');
Route::delete('/commandes/{commande}', [CommandeController::class, 'destroy']) ->name('commandes.destroy');

// Inscription via Paytech
  //  Route::post('/checkout', [App\Http\Controllers\CheckoutController::class, 'inscription'])->name('paytech-subscribe');
 //   Route::get('ipn', [App\Http\Controllers\CheckoutController::class, 'ipn'])->name('paytech-ipn');
 //   Route::get('payment-success/{code}', [App\Http\Controllers\CheckoutController::class, 'success'])->name('paytech.success');
  //  Route::get('plaidoirie-success/{code}', [App\Http\Controllers\CheckoutController::class, 'paymentSuccessView'])->name("paytech.succesview");


});

//Route::post('/paiement/notifier', [PaiementController::class, 'notifier']);

// Facultatif, seulement si tu veux une page de retour manuelle :
// Routes de paiement
Route::get('paiement/retour', [PaiementController::class, 'retour'])->name('paiement.retour');
Route::get('paiement/annule', [PaiementController::class, 'annule'])->name('paiement.annule');
Route::get('paiement/success/{commande}', [PaiementController::class, 'success'])->name('paiement.success');

// Webhook PayDunya (sans CSRF)
Route::post('paydunya/webhook', [PaiementController::class, 'notifier'])
     ->withoutMiddleware(['csrf'])
     ->name('api.paydunya.webhook');

// Callback utilisateur
Route::get('paiement/callback', [PaiementController::class, 'handleCallback'])
     ->name('paiement.callback');

// Debug (route temporaire - à supprimer en production)
Route::get('debug-payment/{commande_id}', [DebugController::class, 'debugPayment']);
// Réactivation de l'authentification
//Route::middleware('auth')->get('debug-payment/{commande_id}', [DebugController::class, 'debugPayment']);
// Dans routes/web.php (temporaire)
Route::get('/check-payment/{token}', function($token) {
    $status = PayDunyaHelper::checkPaymentStatus($token);
    dd($status); // Affiche le vrai statut chez PayDunya
});


// Auth
require __DIR__.'/auth.php';
