<?php

use App\Http\Controllers\Admin\AdminGameController;
use App\Http\Controllers\Admin\AdminGenreController;
use App\Http\Controllers\Admin\AdminPlatformController;
use App\Http\Controllers\Admin\AdminPublisherController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\GameListController;
use App\Http\Controllers\GameVoteController;
use App\Http\Controllers\GenreController;
use App\Http\Controllers\ModerationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PlatformController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ReviewVoteController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserFavoritePublisherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// public routes:
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/games', [GameController::class, 'index']);
Route::get('/games/{game:slug}', [GameController::class, 'show']);

Route::get('/genres', [GenreController::class, 'index']);
Route::get('/genres/{genre:slug}', [GenreController::class, 'show']);

Route::get('/publishers', [PublisherController::class, 'index']);
Route::get('/publishers/{publisher:slug}', [PublisherController::class, 'show']);

Route::get('/platforms', [PlatformController::class, 'index']);
Route::get('/platforms/{platform}', [PlatformController::class, 'show']);

Route::get('/games/{game}/reviews', [ReviewController::class, 'index']);

// requires auth:
Route::middleware('auth:sanctum')->group(function (): void {

    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/me', [UserController::class, 'me']);
    Route::patch('/me', [UserController::class, 'update']);

    Route::post('/games/{game}/reviews', [ReviewController::class, 'store']);
    Route::patch('/reviews/{review}', [ReviewController::class, 'update']);
    Route::delete('/reviews/{review}', [ReviewController::class, 'destroy']);

    Route::post('/reviews/{review}/reply', [ReviewController::class, 'reply']);

    Route::post('/games/{game}/vote', [GameVoteController::class, 'store']);
    Route::delete('/games/{game}/vote', [GameVoteController::class, 'destroy']);

    Route::post('/reviews/{review}/vote', [ReviewVoteController::class, 'store']);
    Route::delete('/reviews/{review}/vote', [ReviewVoteController::class, 'destroy']);

    Route::apiResource('lists', GameListController::class);

    Route::post('/lists/{list}/games', [GameListController::class, 'addGame']);
    Route::delete('/lists/{list}/games', [GameListController::class, 'removeGame']);

    Route::get('/me/favorite-publishers', [UserFavoritePublisherController::class, 'index']);
    Route::post('/me/favorite-publishers', [UserFavoritePublisherController::class, 'store']);
    Route::delete('/me/favorite-publishers/{publisher}', [UserFavoritePublisherController::class, 'destroy']);

    Route::get('/notifications', [NotificationController::class, 'index']);
    Route::patch('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
});

// admin routes:
Route::middleware(['auth:sanctum', 'role.admin'])->prefix('admin')->group(function (): void {
    Route::apiResource('games', AdminGameController::class);
    Route::apiResource('publishers', AdminPublisherController::class);
    Route::apiResource('genres', AdminGenreController::class);
    Route::apiResource('platforms', AdminPlatformController::class);
});

// moderation routes:
Route::middleware(['auth:sanctum', 'role.moderator'])->prefix('moderation')->group(function (): void {
    Route::patch('/reviews/{review}/pin', [ModerationController::class, 'pinReview']);
    Route::patch('/reviews/{review}/unpin', [ModerationController::class, 'unpinReview']);
    Route::delete('/reviews/{review}', [ModerationController::class, 'deleteReview']);
});
