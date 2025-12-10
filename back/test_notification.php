<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Services\NotificationService;
use App\Models\Collaborator;
use App\Models\Conge;
use App\Models\Loan;
use App\Models\Expense;
use App\Models\Paie;
use App\Models\Notification;

// 1. Charger le collaborateur
$collaborator = Collaborator::with('user')->where('user_id', 27)->first();

if (!$collaborator) {
    echo "❌ Aucun collaborateur avec user_id=27\n";
    exit;
}

// 2. Afficher les infos
echo "👤 Collaborateur : " . $collaborator->user->fullname . "\n";
echo "📧 Email : " . $collaborator->user->email . "\n";
echo "🆔 Collaborator ID : " . $collaborator->id . "\n\n";

// 3. Compter les notifications avant
$countBefore = Notification::where('user_id', 27)->count();
echo "📊 Notifications AVANT : " . $countBefore . "\n\n";

// 4. Créer le service
$service = new NotificationService();

// 5. Tester Congé
$conge = Conge::where('collaborator_id', $collaborator->id)->first();
if ($conge) {
    $service->congeApprouve($conge, $collaborator);
    echo "✅ Notification congé envoyée (ID: {$conge->id})\n";
} else {
    echo "⚠️ Pas de congé\n";
}

// 6. Tester Prêt
$loan = Loan::where('collaborator_id', $collaborator->id)->first();
if ($loan) {
    $service->pretApprouve($loan, $collaborator);
    echo "✅ Notification prêt envoyée (ID: {$loan->id})\n";
} else {
    echo "⚠️ Pas de prêt\n";
}

// 7. Tester Note de frais
$expense = Expense::where('collaborator_id', $collaborator->id)->first();
if ($expense) {
    $service->noteDeFraisApprouvee($expense, $collaborator);
    echo "✅ Notification note de frais envoyée (ID: {$expense->id})\n";
} else {
    echo "⚠️ Pas de note de frais\n";
}

// 8. Tester Paie
$paie = Paie::where('collaborator_id', $collaborator->id)->first();
if ($paie) {
    $service->paieEffectuee($paie, $collaborator);
    echo "✅ Notification paie envoyée (ID: {$paie->id})\n";
} else {
    echo "⚠️ Pas de paie\n";
}

// 9. Compter après
$countAfter = Notification::where('user_id', 27)->count();
echo "\n📊 Notifications APRÈS : " . $countAfter . " (+" . ($countAfter - $countBefore) . ")\n\n";

// 10. Afficher les dernières notifications
echo "📋 Dernières notifications :\n";
$notifications = Notification::where('user_id', 27)
    ->orderBy('created_at', 'desc')
    ->take(5)
    ->get();

foreach ($notifications as $n) {
    $lu = $n->lu ? '✅' : '❌';
    echo "{$lu} [{$n->type}] {$n->titre} ({$n->created_at->format('d/m H:i')})\n";
}
