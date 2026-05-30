<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVoteRequest;
use App\Models\Review;
use App\Models\ReviewVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewVoteController extends Controller
{
    public function store(StoreVoteRequest $request, Review $review): JsonResponse
    {
        $vote = ReviewVote::query()->updateOrCreate(
            [
                'user_id' => $request->user()->id,
                'review_id' => $review->id,
            ],
            ['vote' => $request->validated('vote')],
        );

        return response()->json($vote, 201);
    }

    public function destroy(Request $request, Review $review): JsonResponse
    {
        ReviewVote::query()
            ->where('user_id', $request->user()->id)
            ->where('review_id', $review->id)
            ->delete();

        return response()->json(null, 204);
    }
}
