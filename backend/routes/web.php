<?php

use App\Http\Controllers\Admin\InstructionAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Profile\ProfileController;
use App\Http\Controllers\Service\OrderController;
use App\Http\Controllers\Service\ServiceController;
use App\Http\Controllers\Service\StoreClientInfoWebRequest;
use App\Models\Service;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'redirectToKeycloak'])->name('register');
    Route::get('/login', [AuthController::class, 'redirectToKeycloak'])->name('login');
});

Route::get('/auth/keycloak/callback', [AuthController::class, 'handleKeycloakCallback'])
    ->name('keycloak.callback');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $services = Service::active()
            ->whereNull('parent_id')
            ->with('children')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('user.dashboard', compact('services'));
    })->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');

Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    Route::resource('services', ServiceAdminController::class);
    Route::get('/instructions', [InstructionAdminController::class, 'index'])->name('instructions.index');
    Route::post('/instruction-fields', [InstructionAdminController::class, 'store'])->name('instructions.fields.store');
    Route::put('/instruction-fields/{field}', [InstructionAdminController::class, 'update'])->name('instructions.fields.update');
    Route::delete('/instruction-fields/{field}', [InstructionAdminController::class, 'destroy'])->name('instructions.fields.destroy');
    Route::put('/instructions/currencies', [InstructionAdminController::class, 'updateCurrencies'])->name('instructions.currencies.update');
    Route::get('/orders', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
});

Route::get('/upload', [OrderController::class, 'uploadPage'])->name('upload');
Route::post('/upload', [OrderController::class, 'storeUploads'])->name('upload.store');

Route::get('/instructions', [OrderController::class, 'instructionsPage'])->name('instructions');
Route::post('/instructions', [OrderController::class, 'saveInstructions'])->name('instructions.save');

Route::get('/summary', [OrderController::class, 'summaryPage'])->name('summary');
Route::post('/summary/submit', [OrderController::class, 'submit'])->name('summary.submit');

Route::get('/order-confirmed/{order:order_number}', [OrderController::class, 'confirmation'])->name('orders.confirmation');

Route::middleware('auth')->group(function () {
    Route::get('/client-info', fn () => redirect()->route('client-info.create'))
        ->name('client-info.index');
    Route::get('/client-info/create', [StoreClientInfoWebRequest::class, 'create'])
        ->name('client-info.create');
    Route::post('/client-info', [StoreClientInfoWebRequest::class, 'store'])
        ->name('client-info.store');
});
