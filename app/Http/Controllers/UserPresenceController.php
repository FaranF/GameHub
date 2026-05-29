<?php

namespace App\Http\Controllers;

use App\Http\Requests\Storeuser_presenceRequest;
use App\Http\Requests\Updateuser_presenceRequest;
use App\Models\user_presence;

class UserPresenceController extends Controller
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
    public function store(Storeuser_presenceRequest $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(user_presence $user_presence)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(user_presence $user_presence)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Updateuser_presenceRequest $request, user_presence $user_presence)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(user_presence $user_presence)
    {
        //
    }
}
