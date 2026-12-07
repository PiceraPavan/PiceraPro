<?php

use App\Http\Controllers\Admin\ClientInfoApiController;
use App\Http\Controllers\Admin\InstructionAdminController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ServiceAdminController;
use App\Http\Controllers\Service\ServiceController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    return response()->json([
        'success' => true,
        'message' => 'PicEra Module API is working',
        'application' => 'PicEra Pro',
    ]);
});

Route::get('/services', [ServiceController::class, 'apiIndex']);
Route::get('/services/{service}', [ServiceController::class, 'apiShow']);

Route::middleware('keycloak')->get('/user', function (Request $request) {
    $user = $request->attributes->get('keycloak_user');

    return response()->json([
        'success' => true,
        'message' => 'Keycloak authentication successful',
        'user' => [
            'id' => $user->sub ?? null,
            'email' => $user->email ?? null,
            'name' => $user->name ?? null,
        ],
    ]);
});

Route::prefix('admin/services')
    ->name('api.admin.services.')
    ->middleware('keycloak')
    ->group(function () {
        Route::get('/', [ServiceAdminController::class, 'apiIndex'])->name('index');
        Route::post('/', [ServiceAdminController::class, 'apiStore'])->name('store');
        Route::get('/{service}', [ServiceAdminController::class, 'apiShow'])->name('show');
        Route::put('/{service}', [ServiceAdminController::class, 'apiUpdate'])->name('update');
        Route::patch('/{service}', [ServiceAdminController::class, 'apiPatch'])->name('patch');
        Route::delete('/{service}', [ServiceAdminController::class, 'apiDestroy'])->name('destroy');
    });

Route::prefix('admin/instructions')
    ->name('api.admin.instructions.')
    ->middleware('keycloak')
    ->group(function () {
        Route::get('/', [InstructionAdminController::class, 'apiIndex'])->name('index');
        Route::put('/currencies', [InstructionAdminController::class, 'apiUpdateCurrencies'])->name('currencies.update');
        Route::post('/fields', [InstructionAdminController::class, 'apiStore'])->name('fields.store');
        Route::get('/fields/{field}', [InstructionAdminController::class, 'apiShow'])->name('fields.show');
        Route::put('/fields/{field}', [InstructionAdminController::class, 'apiUpdate'])->name('fields.update');
        Route::delete('/fields/{field}', [InstructionAdminController::class, 'apiDestroy'])->name('fields.destroy');
    });

Route::prefix('admin/orders')
    ->name('api.admin.orders.')
    ->middleware('keycloak')
    ->group(function () {
        Route::get('/', [OrderAdminController::class, 'apiIndex'])->name('index');
        Route::get('/{order:order_number}', [OrderAdminController::class, 'apiShow'])->name('show');
        Route::patch('/{order:order_number}/status', [OrderAdminController::class, 'apiUpdateStatus'])->name('status');
    });

Route::middleware('keycloak')->group(function () {
    Route::get('/client-info/requirements/{service}', [ClientInfoApiController::class, 'requirements']);
    Route::get('/client-info', [ClientInfoApiController::class, 'index']);
    Route::post('/client-info', [ClientInfoApiController::class, 'store']);
    Route::get('/client-info/{clientInfo}', [ClientInfoApiController::class, 'show']);
});
