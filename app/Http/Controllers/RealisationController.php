<?php

namespace App\Http\Controllers;

use App\Models\Realisation;
use App\Http\Requests\StoreRealisationRequest;
use App\Http\Requests\UpdateRealisationRequest;

class RealisationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
         return view('realisations.index', [
            'realisations' => Realisation::latest()->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('realisations.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreRealisationRequest $request)
    {
        //
        Realisation::create($request->validated());

        return redirect()->route('realisations.index')
                ->withSuccess('New Realisation is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Realisation $realisation)
    {
        //
        return view('realisations.show', compact('realisation'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Realisation $realisation)
    {
        //
        return view('realisations.edit', compact('realisation'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateRealisationRequest $request, Realisation $realisation)
    {
        //
        $realisation->update($request->validated());

        return redirect()->back()
                ->withSuccess('Realisation is updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Realisation $realisation)
    {
        //
         $realisation->delete();

        return redirect()->route('realisations.index')
                ->withSuccess('Realisation is deleted successfully.');
    }
}
