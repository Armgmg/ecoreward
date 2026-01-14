<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ScanController;
use App\Http\Controllers\Api\PointsController;
use App\Http\Controllers\Api\HistoryController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\API\Admin\UserController as AdminUserController;
use App\Models\Scan;
use Illuminate\Http\Request;
use Laravel\Sanctum\PersonalAccessToken;

/*
|--------------------------------------------------------------------------
| API Routes - Manual Token Validation
|--------------------------------------------------------------------------
*/

// DEBUG ENDPOINT
Route::get('/debug-token', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    return response()->json([
        'bearer_token' => $token ? substr($token, 0, 20) . '...' : null,
        'token_found' => $accessToken !== null,
        'user' => $accessToken ? $accessToken->tokenable : null,
        'auth_header' => $request->header('Authorization'),
    ]);
});

// PUBLIC - No Auth Required
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// PROTECTED - Require Token
Route::post('/scan', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(ScanController::class)->store($request);
});

Route::get('/scans', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(ScanController::class)->userScans($request);
});

Route::get('/scan/{scan}', function(Request $request, Scan $scan) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(ScanController::class)->getScanStatus($scan);
});

Route::get('/points', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(PointsController::class)->index($request);
});

Route::get('/history', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(HistoryController::class)->index($request);
});

Route::get('/rewards', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(RewardController::class)->index();
});

Route::post('/redeem', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(RewardController::class)->redeem($request);
});

Route::get('/me', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(AuthController::class)->me($request);
});

Route::post('/logout', function(Request $request) {
    $token = $request->bearerToken();
    $token = trim($token, '"'); // Remove quotes
    $accessToken = PersonalAccessToken::findToken($token);
    
    if (!$accessToken) {
        return response()->json(['message' => 'Unauthorized'], 401);
    }
    
    $request->setUserResolver(fn() => $accessToken->tokenable);
    return app(AuthController::class)->logout($request);
});
