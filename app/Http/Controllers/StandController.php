<?php

namespace App\Http\Controllers;

use App\Models\Stand;
use Illuminate\Http\Request;
use Inertia\Response;

class StandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): Response
    {
        return inertia('stands/index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): Response
    {
        return inertia('stands/create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): void
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Stand $stand): Response
    {
        return inertia('stands/show', [
            'stand' => $stand,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Stand $stand): void
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Stand $stand): void
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Stand $stand): void
    {
        //
    }
}
