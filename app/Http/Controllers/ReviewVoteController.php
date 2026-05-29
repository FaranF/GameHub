<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storereview_voteRequest;
use App\Http\Requests\Updatereview_voteRequest;
use App\Models\review_vote;

class ReviewVoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Storereview_voteRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(review_vote $review_vote)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(review_vote $review_vote)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updatereview_voteRequest $request, review_vote $review_vote)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(review_vote $review_vote)
    {
        //
    }
}
