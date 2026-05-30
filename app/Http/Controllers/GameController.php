<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\JsonResponse;

class GameController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Game::query()->with('publisher')->latest()->paginate()
        );
    }

    public function show(Game $game): JsonResponse
    {
        return response()->json($game->load('publisher'));
    }
}
