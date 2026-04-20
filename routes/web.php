<?php
//
//use App\Http\Controllers\ProfileController;
//use Illuminate\Support\Facades\Route;
//
//Route::get('/', function () {
//    return view('welcome');
//});
//
//Route::get('/dashboard', function () {
//    return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');
//
//Route::middleware('auth')->group(function () {
//    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
//    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
//    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
//});
//
//require __DIR__.'/auth.php';


use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FamilyController;
use App\Http\Controllers\IncomeController;
use App\Http\Controllers\InvestmentController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\PlannedExpenseController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserManagementController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\BudgetController;

// Page d'accueil publique
Route::get('/', function () {
    return view('welcome');
});

// Routes authentifiées
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Gestion des Dépenses
    Route::resource('expenses', ExpenseController::class);
    Route::post('/expenses/quick', [ExpenseController::class, 'quickStore'])->name('expenses.quick.store');

    // Gestion des Revenus
    Route::resource('incomes', IncomeController::class);

    // Catégories
    Route::resource('categories', CategoryController::class);

    // Gestion des Membres
    Route::resource('members', MemberController::class);

    // Gestion des Budgets
    Route::resource('budgets', BudgetController::class);

    // Gestion des Utilisateurs (Family Users)
    Route::resource('users', UserManagementController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    // Changer mot de passe
    Route::get('/profile/password', [ProfileController::class, 'editPassword'])->name('profile.password.edit');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');


    // === Gestion de Familles ===
    Route::resource('families', FamilyController::class);
    // === Gestion des Membre de Familles ===
    Route::resource('members', MemberController::class);
    // === Gestion des Prévisions de dépenses ===
    Route::resource('planned-expenses', PlannedExpenseController::class);


    // Exports Dépenses
    Route::get('expenses/export/excel', [ExpenseController::class, 'exportExpensesExcel'])->name('expenses.export.excel');
    Route::get('expenses/export/pdf', [ExpenseController::class, 'exportExpensesPdf'])->name('expenses.export.pdf');

    // Exports Revenus (à ajouter plus tard)
    Route::get('incomes/export/excel', [IncomeController::class, 'exportIncomesExcel'])->name('incomes.export.excel');
    Route::get('incomes/export/pdf', [IncomeController::class, 'exportIncomesPdf'])->name('incomes.export.pdf');

    // Export Catégories
    Route::get('categories/export/excel', [CategoryController::class, 'exportCategoriesExcel'])->name('categories.export.excel');

    // === Gestion des investissement et placement ===
    Route::resource('investments', InvestmentController::class);

    // === Gestion des Prêts et emprunts contractés ===
    Route::resource('loans', loanController::class);

    // Ajout de paiement pour un prêt
    Route::post('loans/{loan}/payments', [LoanController::class, 'addPayment'])->name('loans.payments.store');

    // Suppression de paiement
    Route::delete('loans/{loan}/payments/{payment}', [LoanController::class, 'destroyPayment'])
        ->name('loans.payments.destroy');

    // Modification d'un paiement
    Route::put('loans/{loan}/payments/{payment}', [LoanController::class, 'updatePayment'])
        ->name('loans.payments.update');
});

require __DIR__ . '/auth.php';
