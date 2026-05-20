<?php

namespace App\Http\Controllers;

use App\Models\Statement;
use App\Http\Requests\StoreStatementRequest;
use App\Http\Requests\UpdateStatementRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class StatementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('statements.index', [
            'statements' => Statement::latest()->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        return view('statements.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreStatementRequest $request)
    {
        Statement::create($request->validated());
        return redirect()->route('statements.index')->with('success', 'Statement created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Statement $statement)
    {
        return view('statements.show', compact('statement'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Statement $statement)
    {
        return view('statements.edit', compact('statement'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateStatementRequest $request, Statement $statement)
    {
        $statement->update($request->validated());
        return redirect()->route('statements.index')->with('success', 'Statement updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Statement $statement)
    {
        $statement->delete();
        return redirect()->route('statements.index')->with('success', 'Statement deleted successfully.');
    }
}
