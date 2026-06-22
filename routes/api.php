<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\V1\Auth\AuthController;
use App\Http\Controllers\V1\VirtualAccount\VritualAccountsController;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('/', function () {
    return response()->json([
        'status' => true,
        'message' => 'Welcome to the API',
        'data' => null,
    ]);
});

// V1
Route::group(['prefix' => 'v1', 'middleware' => ['json', 'security']], function () {
    // Auth 
    Route::prefix('/auth')->group(function () {
        Route::post('/register', [AuthController::class, 'register']);
        Route::post('/login', [AuthController::class, 'login']);
    });

    // Protected routes
    Route::middleware(['auth:sanctum'])->group(function () {
        // Profile
        Route::prefix('profile')->group(function () {
            Route::get('/', function (Request $request) {
                return response()->json([
                    'status' => true,
                    'message' => 'Authenticated user retrieved successfully',
                    'data' => $request->user(),
                ]);
            });
        });

        // Dynamic Virtual Accounts
        Route::prefix('virtual-accounts')->group(function () {
            Route::prefix('dynamic')->group(function () {
                Route::post('/make-payment', [VritualAccountsController::class, 'makePayment']);
            });
        });
    });
});
