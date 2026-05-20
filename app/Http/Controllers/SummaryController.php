<?php

namespace App\Http\Controllers;

use App\Models\Summary;
use App\Http\Requests\StoreSummaryRequest;
use App\Http\Requests\UpdateSummaryRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use PDF;

class SummaryController extends Controller
{
    public function generatePDF()
    {
        $summaries = Summary::get();
        
    
        $data = [
            'title' => 'List Of Invoices',
            'date' => date('m/d/Y'),
            'summaries' => $summaries,
            'totalSum' => Summary::sum('billable_amount'),
            'totalgst' => Summary::sum('gst_amount'),
            'totalInvoice' => Summary::sum('invoice_amount'),
            'totalReceived' => Summary::sum('received_amount'),
            
        ]; 
        $pdf = PDF::loadView('pksinvoice', $data);
       
        return $pdf->download('pksinvoices.pdf');
    }
    /**
     * Display a listing of the resource.
     */
    public function index() : View
    {
        //
        return view('summaries.index', [
            'summaries' => Summary::latest()->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() : View
    {
        //
        return view('summaries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreSummaryRequest $request) : RedirectResponse
    {
        Summary::create($request->validated());
        return redirect()->route('summaries.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Summary $summary) : View
    {
        return view('summaries.show', compact('summary'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Summary $summary) : View
    {
        return view('summaries.edit', compact('summary'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateSummaryRequest $request, Summary $summary) : RedirectResponse
    {
        $summary->update($request->validated());
        return redirect()->route('summaries.index');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Summary $summary) : RedirectResponse
    {
        $summary->delete();
        return redirect()->route('summaries.index');
    }
}
