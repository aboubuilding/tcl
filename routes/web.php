<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\HomeController;
use App\Http\Controllers\Web\TribunalController;
use App\Http\Controllers\Web\StatisController;
use App\Http\Controllers\Web\ServiceController;
use App\Http\Controllers\Web\RegistreController;
use App\Http\Controllers\Web\PublicationController;
use App\Http\Controllers\Web\JurisprudenceController;
use App\Http\Controllers\Web\ReglementationController;
use App\Http\Controllers\Web\FaquController;
use App\Http\Controllers\Web\ActualiteController;



use App\Http\Controllers\Admin\LoginController as AdminLoginController;
use APP\Http\Controllers\Admin\AffaireController as AdminAffaireController;
use App\Http\Controllers\Admin\AnnonceController as AdminAnnonceController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\AudienceController as AdminAudienceController;
use App\Http\Controllers\Admin\AudienceAffaireController as AdminAudienceAffaireController;
use App\Http\Controllers\Admin\FaqController as AdminFaqController;
use App\Http\Controllers\Admin\JugementController as AdminJugementController;
use App\Http\Controllers\Admin\StatistiqueController as AdminStatistiqueController;
use App\Http\Controllers\Admin\ExpertController as AdminExpertController;



//les routes de la partie frontend

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// Menu notre tribunal 
Route::get('/bienvenue', [TribunalController::class, 'bienvenue'])->name('bienvenue');
Route::get('/organigramme', [TribunalController::class, 'organigramme'])->name('organigramme');
Route::get('/chambre', [TribunalController::class, 'chambre'])->name('chambre');


// Menu Nos services
Route::get('/saisine', [ServiceController::class, 'saisine'])->name('saisine');
Route::get('/recouvrement', [ServiceController::class, 'recouvrement'])->name('recouvrement');
Route::get('/mediatheque', [ServiceController::class, 'mediatheque'])->name('mediatheque');

// Menu rccm
Route::get('/fonctionnement', [RegistreController::class, 'fonctionnement'])->name('fonctionnement');
Route::get('/formalite', [RegistreController::class, 'formalite'])->name('formalite');
Route::get('/registrecom', [RegistreController::class, 'registrecom'])->name('registrecom');
Route::get('/surete', [RegistreController::class, 'surete'])->name('surete');

// Menu des publications 
Route::get('/roleaudience', [PublicationController::class, 'roleaudience'])->name('roleaudience');
Route::get('/compterendu', [PublicationController::class, 'compterendu'])->name('compterendu');
Route::get('/decision', [PublicationController::class, 'decision'])->name('decision');
Route::get('/ordonnance', [PublicationController::class, 'ordonnance'])->name('ordonnance');

// Menu Statistique
Route::get('/tribunalcommerce', [StatisController::class, 'tribunalcommerce'])->name('tribunalcommerce');
Route::get('/affairefonciece', [StatisController::class, 'affairefonciece'])->name('affairefonciece');
Route::get('/listemagistrats', [StatisController::class, 'listemagistrats'])->name('listemagistrats');
Route::get('/insolvabilite/listeexperts', [StatisController::class, 'listeexperts'])->name('listeexperts');
Route::get('/insolvabilite/statspc', [StatisController::class, 'statspc'])->name('statspc');

// Menu jurisprudence 
Route::get('/tclome/jugemnts', [JurisprudenceController::class, 'jugemnts'])->name('jugemnts');
Route::get('/tclome/ordonnances', [JurisprudenceController::class, 'ordonnances'])->name('ordonnances');
Route::get('/caplome/arretsca', [JurisprudenceController::class, 'arretsca'])->name('arretsca');
Route::get('/caplome/ordonnancesca', [JurisprudenceController::class, 'ordonnancesca'])->name('ordonnancesca');
Route::get('/coursupreme/arretscs', [JurisprudenceController::class, 'arretscs'])->name('arretscs');
Route::get('/coursupreme/ordonnancescs', [JurisprudenceController::class, 'ordonnancescs'])->name('ordonnancescs');
Route::get('/autrejuridiction/arretccja', [JurisprudenceController::class, 'arretccja'])->name('arretccja');
Route::get('/autrejuridiction/jugementsplmc', [JurisprudenceController::class, 'jugementsplmc'])->name('jugementsplmc');

// Menu reglementations 
Route::get('/textes', [ReglementationController::class, 'textes'])->name('textes');
Route::get('/lois', [ReglementationController::class, 'lois'])->name('lois');
Route::get('/actesuniformes', [ReglementationController::class, 'actesuniformes'])->name('actesuniformes');
Route::get('/arretes', [ReglementationController::class, 'arretes'])->name('arretes');
Route::get('/decrets', [ReglementationController::class, 'decrets'])->name('decrets');
Route::get('/formulaire', [ReglementationController::class, 'formulaire'])->name('formulaire');
Route::get('/annonces', [ReglementationController::class, 'annonces'])->name('annonces');

// Menu faq 
Route::get('/faqindex', [FaquController::class, 'faqindex'])->name('faqindex');

// Menu actualites 
Route::get('/actualite', [ActualiteController::class, 'actualite'])->name('actualite');













//les routes de la partie admin
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('login', [AdminLoginController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AdminLoginController::class, 'login']);
        Route::get('forgot-password', [AdminLoginController::class, 'showForgotForm'])->name('password.request');
        Route::post('forgot-password', [AdminLoginController::class, 'sendResetLink'])->name('password.email');
        Route::get('reset-password/{token}', [AdminLoginController::class, 'showResetForm'])->name('password.reset');
        Route::post('reset-password', [AdminLoginController::class, 'reset'])->name('password.update');
    });


// =============================================GESTION AFFAIRES
    Route::prefix('affaires')->name('affaires.')->group(function () {
        Route::get('/', [AdminAffaireController::class, 'index'])->name('index');
        Route::get('/create', [AdminAffaireController::class, 'create'])->name('create');
        Route::post('/', [AdminAffaireController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminAffaireController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminAffaireController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminAffaireController::class, 'destroy'])->name('destroy');
        
    });


// =============================================GESTION ANNONCES
    Route::prefix('annonces')->name('annonces.')->group(function () {
        Route::get('/', [AdminAnnonceController::class, 'adminIndex'])->name('index');
        Route::get('/create', [AdminAnnonceController::class, 'create'])->name('create');
        Route::post('/', [AdminAnnonceController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminAnnonceController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminAnnonceController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminAnnonceController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/publier', [AdminAnnonceController::class, 'publier'])->name('publier');
        Route::post('/{id}/depublier', [AdminAnnonceController::class, 'depublier'])->name('depublier');
        Route::post('/{id}/programmer', [AdminAnnonceController::class, 'programmer'])->name('programmer');
        Route::get('/statistiques', [AdminAnnonceController::class, 'statistiques'])->name('statistiques');

    });


// =============================================GESTION ARTICLES
    Route::prefix('articles')->name('articles.')->group(function () {
        Route::get('/', [AdminArticleController::class, 'adminIndex'])->name('index');
        Route::get('/create', [AdminArticleController::class, 'create'])->name('create');
        Route::post('/', [AdminArticleController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminArticleController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminArticleController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminArticleController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/publier', [AdminArticleController::class, 'publier'])->name('publier');
        Route::post('/{id}/depublier', [AdminArticleController::class, 'depublier'])->name('depublier');
        Route::post('/{id}/programmer', [AdminArticleController::class, 'programmer'])->name('programmer');
        Route::get('/statistiques', [AdminArticleController::class, 'statistiques'])->name('statistiques');

    });

// =============================================GESTION AUDIENCES
Route::prefix('audiences')->name('audiences.')->group(function () {
    Route::get('/', [AdminAudienceController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminAudienceController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [AdminAudienceController::class, 'create'])->name('create');
    Route::post('/', [AdminAudienceController::class, 'store'])->name('store');
    Route::get('/{id}', [AdminAudienceController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AdminAudienceController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminAudienceController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminAudienceController::class, 'destroy'])->name('destroy');
    Route::get('/filter', [AdminAudienceController::class, 'filter'])->name('filter');

});


// =============================================GESTION AUDIENCES AFFAIRES
Route::prefix('audience-affaires')->name('audience_affaires.')->group(function () {
    Route::get('/', [AdminAudienceAffaireController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminAudienceAffaireController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [AdminAudienceAffaireController::class, 'create'])->name('create');
    Route::post('/', [AdminAudienceAffaireController::class, 'store'])->name('store');
    Route::delete('/', [AdminAudienceAffaireController::class, 'destroy'])->name('destroy');
    Route::post('/{id}/toggle-etat', [AdminAudienceAffaireController::class, 'toggleEtat'])->name('toggleEtat');
    Route::post('/quick-attach', [AdminAudienceAffaireController::class, 'quickAttach'])->name('quickAttach');

});


// =============================================GESTION FAQS
Route::prefix('faqs')->name('faqs.')->group(function () {
    Route::get('/', [AdminFaqController::class, 'index'])->name('index');
    Route::get('/create', [AdminFaqController::class, 'create'])->name('create');
    Route::post('/', [AdminFaqController::class, 'store'])->name('store');
    Route::get('/{id}', [AdminFaqController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AdminFaqController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminFaqController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminFaqController::class, 'destroy'])->name('destroy');
    Route::get('/search', [AdminFaqController::class, 'search'])->name('search');
    Route::get('/categorie/{categorie}', [AdminFaqController::class, 'parCategorie'])->name('categorie');

});


// =============================================GESTION JUGEMENTS
Route::prefix('jugements')->name('jugements.')->group(function () {
    Route::get('/', [AdminJugementController::class, 'index'])->name('index');
    Route::get('/dashboard', [AdminJugementController::class, 'dashboard'])->name('dashboard');
    Route::get('/create', [AdminJugementController::class, 'create'])->name('create');
    Route::post('/', [AdminJugementController::class, 'store'])->name('store');
    Route::get('/{id}', [AdminJugementController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AdminJugementController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminJugementController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminJugementController::class, 'destroy'])->name('destroy');
    Route::get('/affaire/{affaireId}', [AdminJugementController::class, 'byAffaire'])->name('byAffaire');

});

// =============================================GESTION JUGEMENTS
Route::prefix('statistiques')->name('statistiques.')->group(function () {
    Route::get('/', [AdminStatistiqueController::class, 'index'])->name('index');
    Route::get('/valides', [AdminStatistiqueController::class, 'valides'])->name('valides');
    Route::get('/type/{type}', [AdminStatistiqueController::class, 'parType'])->name('parType');
    Route::get('/date', [AdminStatistiqueController::class, 'parDate'])->name('parDate');
    Route::get('/affaires', [AdminStatistiqueController::class, 'affaires'])->name('affaires');
    Route::get('/audiences', [AdminStatistiqueController::class, 'audiences'])->name('audiences');
    Route::get('/jugements', [AdminStatistiqueController::class, 'jugements'])->name('jugements');
    Route::get('/acteurs', [AdminStatistiqueController::class, 'acteurs'])->name('acteurs');
    Route::get('/analyse', [AdminStatistiqueController::class, 'analyse'])->name('analyse');

});

//===================================================GESTION DES EXPERTS
Route::prefix('experts')->name('experts.')->group(function () {
    Route::get('/', [AdminExpertController::class, 'index'])->name('index');
    Route::get('/create', [AdminExpertController::class, 'create'])->name('create');
    Route::post('/', [AdminExpertController::class, 'store'])->name('store');
    Route::get('/{id}', [AdminExpertController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AdminExpertController::class, 'edit'])->name('edit');
    Route::put('/{id}', [AdminExpertController::class, 'update'])->name('update');
    Route::delete('/{id}', [AdminExpertController::class, 'destroy'])->name('destroy');
    Route::get('/search', [AdminExpertController::class, 'search'])->name('search');
    Route::get('/actifs', [AdminExpertController::class, 'actifs'])->name('actifs');
    Route::get('/specialite/{specialite}', [AdminExpertController::class, 'parSpecialite'])->name('specialite');
    Route::get('/disponibles', [AdminExpertController::class, 'disponibles'])->name('disponibles');
    Route::get('/statistiques', [AdminExpertController::class, 'statistiques'])->name('statistiques');

});


});