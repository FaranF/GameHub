<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreReviewReplyRequest;
use App\Http\Requests\StoreReviewRequest;
use App\Http\Requests\UpdateReviewRequest;
use App\Models\Game;
use App\Models\Review;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Game $game): JsonResponse
    {
        $reviews = $game->reviews()
            ->whereNull('parent_review_id')
            ->with(['user', 'replies.user'])
            ->latest()
            ->paginate();

        return response()->json($reviews);
    }

    public function store(StoreReviewRequest $request, Game $game): JsonResponse
    {
        $review = $game->reviews()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return response()->json($review->load('user'), 201);
    }

    public function update(UpdateReviewRequest $request, Review $review): JsonResponse
    {
        $this->authorizeReviewOwner($request, $review);

        $review->update($request->validated());

        return response()->json($review->fresh()->load('user'));
    }

    public function destroy(Request $request, Review $review): JsonResponse
    {
        $this->authorizeReviewOwner($request, $review);

        $review->delete();

        return response()->json(null, 204);
    }

    public function reply(StoreReviewReplyRequest $request, Review $review): JsonResponse
    {
        $reply = Review::query()->create([
            'user_id' => $request->user()->id,
            'game_id' => $review->game_id,
            'parent_review_id' => $review->id,
            'content' => $request->validated('content'),
        ]);

        return response()->json($reply->load('user'), 201);
    }

    private function authorizeReviewOwner(Request $request, Review $review): void
    {
        if ($request->user()?->id !== $review->user_id) {
            abort(403);
        }
    }
}
