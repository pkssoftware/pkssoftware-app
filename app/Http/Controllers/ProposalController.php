<?php

namespace App\Http\Controllers;

use App\Models\Proposal;
use App\Models\Product;
use App\Models\Customer;
use App\Http\Requests\StoreProposalRequest;
use App\Http\Requests\UpdateProposalRequest;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;


class ProposalController extends Controller
{
    public function generateProposalPDF()
    {
        $proposals = Proposal::get();
        
    
        $data = [
            'title' => 'List Of Proposals',
            'date' => date('m/d/Y'),
            'proposals' => $proposals,
            'totalSum' => Proposal::sum('total_price'),
        ]; 
        $pdf = Pdf::loadView('projects', $data);
       
        return $pdf->download('proposals.pdf');
            
            
        
        
    }
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        return view('proposals.index', [
            'proposals' => Proposal::latest()->paginate(3)
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
                return view('proposals.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreProposalRequest $request)
    {
        //
                        Proposal::create($request->validated());

        return redirect()->route('proposals.index')
                ->withSuccess('New Prooposal is added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Proposal $proposal)
    {
        //
        return view('proposals.show', compact('proposal'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Proposal $proposal)
    {
        //
        return view('proposals.edit', compact('proposal'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateProposalRequest $request, Proposal $proposal)
    {
        //
        $proposal->update($request->validated());

        return redirect()->back()
                ->withSuccess('Proposal is updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Proposal $proposal)
    {
        //
        $proposal->delete();

        return redirect()->route('proposals.index')
                ->withSuccess('Proposal is deleted successfully.');
    }
    public function downloadPDF($id)
    {
        $date = Carbon::now();


        $monthName = $date->format('F');
        // 1. Fetch data from database
        //$proposals = Proposal::findOrFail($id);
            $id1 = 6; // Example ID for products
         $proposals = Proposal::where('id', $id)->first(); // Data from table 1
         $products = Product::where('id', $id1)->get(); // Data from table 2
         $customers = Customer::where('id', $id1)->get(); // Data from table 3
       

        // 2. Load the blade view and pass data
        $pdf = Pdf::loadView('proposals', compact('proposals', 'products', 'customers'));

        // 3. Download or Stream the PDF
        return $pdf->download('proposal_'.$proposals->id.'.pdf');
    }
}
