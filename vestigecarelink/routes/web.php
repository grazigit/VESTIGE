<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogueController;
use App\Http\Controllers\ChatbotController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RendezVousController;
use App\Http\Controllers\PaiementController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AiController;
use App\Services\GroqService;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

// Pages publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/catalogue', [CatalogueController::class, 'index'])->name('catalogue.index');
Route::get('/catalogue/{medicament}', [CatalogueController::class, 'show'])->name('catalogue.show');

// Chatbot (multi-tours avec historique de session)
Route::get('/chatbot', [ChatbotController::class, 'index'])->name('chatbot.index');
Route::post('/chatbot/message', [ChatbotController::class, 'message'])->name('chatbot.message');
Route::post('/chatbot/clear', [ChatbotController::class, 'clear'])->name('chatbot.clear');

// Outils IA (accès public pour l'ordonnance et les symptômes, admin pour le rapport)
Route::get('/ai/symptoms', [AiController::class, 'symptomsForm'])->name('ai.symptoms');
Route::post('/ai/symptoms', [AiController::class, 'analyzeSymptoms'])->name('ai.symptoms.analyze');
Route::get('/ai/ordonnance', [AiController::class, 'ordonnanceForm'])->name('ai.ordonnance');
Route::post('/ai/ordonnance', [AiController::class, 'summarizeOrdonnance'])->name('ai.ordonnance.summarize');

// Authentification
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// Routes protégées
Route::middleware(['auth'])->group(function () {
    
    // Dashboards
    Route::get('/dashboard/patient', [DashboardController::class, 'patient'])->name('dashboard.patient');
    Route::get('/dashboard/medecin', [DashboardController::class, 'medecin'])->name('dashboard.medecin');
    Route::get('/dashboard/admin', [DashboardController::class, 'admin'])->name('dashboard.admin');
    
    // Rendez-vous
    Route::prefix('rendez-vous')->name('rendez-vous.')->group(function () {
        Route::get('/', [RendezVousController::class, 'index'])->name('index');
        Route::get('/create', [RendezVousController::class, 'create'])->name('create');
        Route::post('/', [RendezVousController::class, 'store'])->name('store');
        Route::get('/{rendezVous}', [RendezVousController::class, 'show'])->name('show');
        Route::get('/{rendezVous}/edit', [RendezVousController::class, 'edit'])->name('edit');
        Route::put('/{rendezVous}', [RendezVousController::class, 'update'])->name('update');
        Route::delete('/{rendezVous}', [RendezVousController::class, 'destroy'])->name('destroy');
    });
    
    // Paiements
    Route::prefix('paiements')->name('paiements.')->group(function () {
        Route::get('/', [PaiementController::class, 'index'])->name('index');
        Route::get('/create', [PaiementController::class, 'create'])->name('create');
        Route::post('/', [PaiementController::class, 'store'])->name('store');
        Route::get('/history', [PaiementController::class, 'history'])->name('history');
        Route::get('/{paiement}', [PaiementController::class, 'show'])->name('show');
    });
    
    // Profil utilisateur
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->name('profil.password');

    // Dossiers médicaux (résumé IA via GroqService)
    Route::match(['GET', 'POST'], '/dossiers-medicaux', function(\Illuminate\Http\Request $request, GroqService $groq) {
        $user = auth()->user();
        $consultations = $user->patient
            ? $user->patient->consultations()->with(['medecin', 'ordonnances'])->latest()->get()
            : collect();

        $aiSummary = null;

        if ($request->isMethod('post') && $request->input('generate_summary') && $consultations->count() > 0) {
            $dossierTexte = $consultations->map(function($c) {
                return "• Le {$c->date_consultation->format('d/m/Y')} avec Dr. {$c->medecin->name} : motif={$c->motif_consultation}" .
                       ($c->diagnostic ? ", diagnostic={$c->diagnostic}" : '') .
                       ($c->recommandations ? ", recommandations={$c->recommandations}" : '');
            })->implode("\n");

            $aiSummary = $groq->summarizeDossier($dossierTexte);
        }

        return view('dossiers.index', compact('consultations', 'aiSummary'));
    })->name('dossiers.index');

    // Rapport IA admin (AJAX)
    Route::post('/ai/admin-report', [AiController::class, 'generateReport'])->name('ai.admin-report');
});
