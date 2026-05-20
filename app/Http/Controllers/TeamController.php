<?php

namespace App\Http\Controllers;

use App\Models\Team;
use App\Http\Requests\StoreTeamRequest;
use App\Http\Requests\UpdateTeamRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use PDF;

class TeamController extends Controller
{
    public function generatePaidPDF()
    {
        $teams = Team::get();
        
    
        $data = [
            'title' => 'List Of Payments Done',
            'date' => date('m/d/Y'),
            'teams' => $teams,
            'totalSum' => Team::sum('paid_amount'),
        ]; 
        $pdf = PDF::loadView('team', $data);
       
        return $pdf->download('teams.pdf');
            
            
        
        
    }

    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        $teams = Team::latest()->paginate(10);
        return view('teams.index', compact('teams'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        return view('teams.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTeamRequest $request) : RedirectResponse
    {
        Team::create($request->validated());

        return redirect()->route('teams.index');

    }

    /**
     * Display the specified resource.
     */
    public function show(Team $team) : View
    {
        return view('teams.show', compact('team'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Team $team) : View
    {
        return view('teams.edit', compact('team'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTeamRequest $request, Team $team) : RedirectResponse
    {
        $team->update($request->validated());

        return redirect()->route('teams.index');
    }
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Team $team) : RedirectResponse
    {
        $team->delete();

        return redirect()->route('teams.index');
    }
}
