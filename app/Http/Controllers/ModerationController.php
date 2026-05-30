<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\JsonResponse;

class ModerationController extends Controller
{
    public function pinReview(Review $review): JsonResponse
    {
        $review->update(['is_pinned' => true]);

        return response()->json($review->fresh());
    }

    public function unpinReview(Review $review): JsonResponse
    {
        $review->update(['is_pinned' => false]);

        return response()->json($review->fresh());
    }

    public function deleteReview(Review $review): JsonResponse
    {
        $review->delete();

        return response()->json(null, 204);
    }
}
