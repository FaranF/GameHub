<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeuser_favorite_genreRequest;
use App\Http\Requests\Updateuser_favorite_genreRequest;
use App\Models\user_favorite_genre;

class UserFavoriteGenreController extends Controller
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
    public function store(Storeuser_favorite_genreRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(user_favorite_genre $user_favorite_genre)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(user_favorite_genre $user_favorite_genre)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updateuser_favorite_genreRequest $request, user_favorite_genre $user_favorite_genre)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user_favorite_genre $user_favorite_genre)
    {
        //
    }
}
