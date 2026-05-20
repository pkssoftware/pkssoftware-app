@extends('summaries.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Add New Summary
                </div>
                <div class="float-end">
                    <a href="{{ route('summaries.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('summaries.store') }}" method="post">
                    @csrf

                    

                    <div class="mb-3 row">
                        <label for="invoice_number" class="col-md-4 col-form-label text-md-end text-start">Invoice Number</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('invoice_number') is-invalid @enderror" id="invoice_number" name="invoice_number" value="{{ old('invoice_number') }}">
                            @error('invoice_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="invoice_date" class="col-md-4 col-form-label text-md-end text-start">Invoice Date</label>
                        <div class="col-md-6">
                          <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ old('invoice_date') }}">
                            @error('invoice_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="customer_name" class="col-md-4 col-form-label text-md-end text-start">Customer Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="customer_name" name="customer_name" value="{{ old('customer_name') }}">
                            @error('customer_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="billable_amount" class="col-md-4 col-form-label text-md-end text-start">Billable Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('billable_amount') is-invalid @enderror" id="billable_amount" name="billable_amount" value="{{ old('billable_amount') }}">
                            @error('billable_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start">GST Rate</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_rate') is-invalid @enderror" id="gst_rate" name="gst_rate" value="{{ old('gst_rate') }}">
                            @error('gst_rate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="gst_amount" class="col-md-4 col-form-label text-md-end text-start">GST Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_amount') is-invalid @enderror" id="gst_amount" name="gst_amount" value="{{ old('gst_amount') }}">
                            @error('gst_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>


                    <div class="mb-3 row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start">Invoice Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('invoice_amount') is-invalid @enderror" id="invoice_amount" name="invoice_amount" value="{{ old('invoice_amount') }}">
                            @error('invoice_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                     <div class="mb-3 row">
                        <label for="received_amount" class="col-md-4 col-form-label text-md-end text-start">Received Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('received_amount') is-invalid @enderror" id="received_amount" name="received_amount" value="{{ old('received_amount') }}">
                            @error('received_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                     <div class="mb-3 row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start">Balance Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('balance_amount') is-invalid @enderror" id="balance_amount" name="balance_amount" value="{{ old('balance_amount') }}">
                            @error('balance_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3 row">
                        <label for="expenses_amount" class="col-md-4 col-form-label text-md-end text-start">Expenses Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('expenses_amount') is-invalid @enderror" id="expenses_amount" name="expenses_amount" value="{{ old('expenses_amount') }}">
                            @error('expenses_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                        <div class="mb-3 row">
                            <label for="profit_amount" class="col-md-4 col-form-label text-md-end text-start">Profit Amount</label>
                            <div class="col-md-6">
                            <input type="number" step="0.01" class="form-control @error('profit_amount') is-invalid @enderror" id="profit_amount" name="profit_amount" value="{{ old('profit_amount') }}">
                                @error('profit_amount')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                     

                        

                    
                                        
                    
                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Add Payment">
                    </div>
                    
                </form>
            </div>
        </div>
    </div>    
</div>
    
@endsection