<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\UserController;

// ==================== ROUTES PUBLIQUES ====================

// Page d'accueil
Route::get('/', [HomeController::class, 'index'])->name('home');

// CONNEXION (email + mot de passe - email réel)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');

// INSCRIPTION (email + mot de passe + confirmation + centre d'intérêt)
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// DÉCONNEXION
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Pages du site
Route::view('/presentation', 'presentation')->name('presentation');
Route::view('/histoire', 'histoire')->name('histoire');
Route::view('/equipe', 'equipe')->name('equipe');
Route::view('/decouvrir', 'decouvrir')->name('decouvrir');
Route::view('/documentation', 'documentation')->name('documentation');
Route::view('/localisation', 'localisation')->name('localisation');
Route::view('/formation', 'formation')->name('formation');
Route::view('/recrutement', 'recrutement')->name('recrutement');
Route::view('/actualites', 'actualites')->name('actualites');
Route::view('/contact', 'contact')->name('contact');
Route::view('/conditions-generales', 'documentation')->name('terms');

// Services
Route::prefix('services')->group(function () {
    Route::view('/etudes-conseil', 'services.etudes')->name('services.etudes');
    Route::view('/genie-rural-btp', 'services.genie')->name('services.genie');
    Route::view('/audits-gestion', 'services.audits')->name('services.audits');
    Route::view('/formations-communications', 'services.formations')->name('services.formations');
    Route::view('/assistance-administrative-grh', 'services.administratif')->name('services.administratif');
    Route::view('/micro-finances-services-financiers', 'services.finances')->name('services.finances');
    Route::view('/systemes-informatiques-reseaux-telecom', 'services.informatique')->name('services.informatique');
});

// ==================== ROUTES PROTÉGÉES ====================

Route::middleware(['auth'])->group(function () {
    // Tableau de bord
    Route::get('/dashboard', function () {
        return view('dashboard', [
            'user' => auth()->user(),
            'totalUsers' => \App\Models\User::count()
        ]);
    })->name('dashboard');

    // Profil utilisateur
    Route::prefix('profile')->name('profile.')->group(function () {
        Route::get('/', [ProfileController::class, 'show'])->name('show');
        Route::get('/edit', [ProfileController::class, 'edit'])->name('edit');
        Route::put('/update', [ProfileController::class, 'update'])->name('update');
        Route::put('/change-password', [ProfileController::class, 'changePassword'])->name('change-password');
    });
});

// ==================== ROUTES ADMIN ====================

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
});

// ==================== ROUTES DE TEST ====================

Route::get('/test-system', function() {
    echo "<h1>Test du système d'authentification</h1>";

    echo "<h2>1. Vérification des routes :</h2>";
    $testRoutes = [
        ['login', 'Connexion'],
        ['register', 'Inscription'],
        ['dashboard', 'Tableau de bord'],
        ['profile.show', 'Profil'],
    ];

    foreach ($testRoutes as $route) {
        try {
            $url = route($route[0]);
            echo "<p style='color: green;'>✅ {$route[1]} : <a href='$url'>$url</a></p>";
        } catch (Exception $e) {
            echo "<p style='color: red;'>❌ {$route[1]} : ERREUR</p>";
        }
    }

    echo "<h2>2. Vérification des vues :</h2>";
    $views = ['auth.login', 'auth.register', 'dashboard', 'profile.show'];
    foreach ($views as $view) {
        if (view()->exists($view)) {
            echo "<p style='color: green;'>✅ Vue $view existe</p>";
        } else {
            echo "<p style='color: red;'>❌ Vue $view manquante</p>";
        }
    }

    echo "<h2>3. Test de connexion à la base :</h2>";
    try {
        $count = \App\Models\User::count();
        echo "<p style='color: green;'>✅ Base OK - $count utilisateur(s)</p>";
    } catch (Exception $e) {
        echo "<p style='color: red;'>❌ Erreur base : " . $e->getMessage() . "</p>";
    }

    echo "<h2>4. Liens de test :</h2>";
    echo "<ul>";
    echo "<li><a href='" . url('/login') . "'>Page de connexion</a></li>";
    echo "<li><a href='" . url('/register') . "'>Page d'inscription</a></li>";
    echo "<li><a href='" . url('/') . "'>Accueil</a></li>";
    echo "</ul>";
});
