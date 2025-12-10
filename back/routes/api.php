<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollaboratorController;
use App\Http\Controllers\PaieController;
use App\Http\Controllers\DeclarationController;
use App\Http\Controllers\CongeController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Broadcast;

// Route publique de login
Route::post('/login', [AuthController::class, 'login']);

// ✅ GROUPE AUTHENTIFIÉ : Toutes les routes protégées
Route::middleware('auth:api')->group(function () {

    // ✅ CORRECTION : Route broadcasting DANS le groupe authentifié
    // Cette ligne gère automatiquement POST /broadcasting/auth
    Broadcast::routes(['middleware' => ['auth:api']]);

    // Routes d'authentification
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [UserController::class, 'me']);
    Route::get('/dashboard', [UserController::class, 'dashboard']);
    Route::get('/collaborators', [CollaboratorController::class, 'index']);
    Route::put('/profile', [CollaboratorController::class, 'updateProfile']);

    // ✅ ROUTES PHOTO DE PROFIL (Tous les utilisateurs authentifiés)
    Route::post('/profile/photo', [ProfileController::class, 'uploadPhoto']);
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto']);

    // ✅ ROUTE CHANGEMENT MOT DE PASSE (Tous les utilisateurs authentifiés)
    Route::post('/change-password', [ProfileController::class, 'changePassword']);

    // ✅ ROUTES PRÊTS/AVANCES (COLLABORATEURS)
    Route::get('/loans/my-loans', [LoanController::class, 'myLoans']);
    Route::post('/loans', [LoanController::class, 'store']);
    Route::delete('/loans/{id}', [LoanController::class, 'destroy']);

    // ✅ ROUTES NOTES DE FRAIS (COLLABORATEURS)
    Route::get('/expenses/my-expenses', [ExpenseController::class, 'myExpenses']);
    Route::post('/expenses', [ExpenseController::class, 'store']);
    Route::delete('/expenses/{id}', [ExpenseController::class, 'destroy']);

    // 🔔 ROUTES NOTIFICATIONS (TOUS LES UTILISATEURS AUTHENTIFIÉS)
    Route::prefix('notifications')->group(function () {
        Route::get('/', [NotificationController::class, 'index']);
        Route::get('/non-lues', [NotificationController::class, 'nonLues']);
        Route::get('/count', [NotificationController::class, 'count']);
        Route::post('/marquer-tout-lu', [NotificationController::class, 'marquerToutCommeLu']);
        Route::post('/{id}/marquer-lu', [NotificationController::class, 'marquerCommeLu']);
        Route::delete('/{id}', [NotificationController::class, 'destroy']);
    });

    // Routes historiques collaborateurs
    Route::get('/collaborators/{id}/conges', [CongeController::class, 'historique']);
    Route::get('/collaborators/{id}/paies', [PaieController::class, 'historique']);

    // ROUTES PARCOURS PROFESSIONNEL
    Route::get('/collaborators/{id}/parcours', [CollaboratorController::class, 'getParcours']);
    Route::post('/collaborators/{id}/parcours', [CollaboratorController::class, 'addParcours']);

    // ROUTES FORMATIONS
    Route::get('/collaborators/{id}/formations', [CollaboratorController::class, 'getFormations']);
    Route::post('/collaborators/{id}/formations', [CollaboratorController::class, 'addFormation']);

    // ROUTES ÉQUIPEMENTS
    Route::get('/collaborators/{id}/equipements', [CollaboratorController::class, 'getEquipements']);

    // ROUTES DOCUMENTS
    Route::get('/collaborators/{collaboratorId}/documents', [DocumentController::class, 'getByCollaborator']);
    Route::get('/documents/{id}', [DocumentController::class, 'show']);
    Route::get('/documents/{id}/download', [DocumentController::class, 'download']);

    // ANCIENNES ROUTES CONTRATS
    Route::get('/collaborators/{id}/contrat', [CollaboratorController::class, 'getContrat']);
    Route::get('/collaborators/{id}/contrat/download', [CollaboratorController::class, 'downloadContrat']);

    // Routes congés
    Route::apiResource('conges', CongeController::class);

    // Routes Admin
    Route::middleware('role:Admin,Administrateur')->group(function () {
        Route::post('/collaborators', [CollaboratorController::class, 'store']);
        Route::get('/collaborators/{id}', [CollaboratorController::class, 'show']);
        Route::put('/collaborators/{id}', [CollaboratorController::class, 'update']);
        Route::delete('/collaborators/{id}', [CollaboratorController::class, 'destroy']);
        Route::get('/users', [UserController::class, 'index']);

        // ROUTES ENTRETIENS ANNUELS
        Route::get('/collaborators/{id}/entretiens', [CollaboratorController::class, 'getEntretiens']);
        Route::post('/collaborators/{id}/entretiens', [CollaboratorController::class, 'addEntretien']);

        // ROUTES ÉQUIPEMENTS (Ajout)
        Route::post('/collaborators/{id}/equipements', [CollaboratorController::class, 'addEquipement']);

        // ROUTES DOCUMENTS (Upload et suppression)
        Route::post('/collaborators/{collaboratorId}/documents', [DocumentController::class, 'store']);
        Route::delete('/documents/{id}', [DocumentController::class, 'destroy']);

        // ANCIENNES ROUTES CONTRATS
        Route::post('/collaborators/{id}/contrat', [CollaboratorController::class, 'uploadContrat']);
        Route::delete('/collaborators/{id}/contrat', [CollaboratorController::class, 'deleteContrat']);

        // ROUTES CONGÉS AVEC APPROBATION/REJET
        Route::post('/conges/{id}/approve', [CongeController::class, 'approve']);
        Route::post('/conges/{id}/reject', [CongeController::class, 'reject']);
    });

    // Routes Admin et Comptable
    Route::middleware('role:Admin,Administrateur,Comptable')->group(function () {
        // Gestion des paies
        Route::apiResource('paies', PaieController::class);
        Route::post('/paies/generate-auto', [PaieController::class, 'generateAuto']);

        // Gestion des déclarations
        Route::apiResource('declarations', DeclarationController::class);
        Route::post('/declarations/generate-auto', [DeclarationController::class, 'generateAuto']);

        // ROUTES PRÊTS
        Route::get('/loans', [LoanController::class, 'index']);
        Route::patch('/loans/{id}', [LoanController::class, 'update']);
        Route::post('/loans/{id}/approve', [LoanController::class, 'approve']);
        Route::post('/loans/{id}/reject', [LoanController::class, 'reject']);

        // ROUTES NOTES DE FRAIS
        Route::get('/expenses', [ExpenseController::class, 'index']);
        Route::patch('/expenses/{id}', [ExpenseController::class, 'update']);
        Route::post('/expenses/{id}/approve', [ExpenseController::class, 'approve']);
        Route::post('/expenses/{id}/reject', [ExpenseController::class, 'reject']);
    });
});
