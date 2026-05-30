<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoteRequest;
use App\Models\Game;
use App\Models\GameVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GameVoteController extends Controller
{
    public function store(StoreVoteRequest $request, Game $game): JsonResponse
    {
        $vote = GameVote::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'game_id' => $game->id,
            ],
            ['vote' => $request->validated('vote')],
        );

        return response()->json($vote, 201);
    }

    public function destroy(Request $request, Game $game): JsonResponse
    {
        GameVote::query()
            ->where('user_id', $request->user()->id)
            ->where('game_id', $game->id)
            ->delete();

        return response()->json(null, 204);
    }
}
