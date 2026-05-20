@extends('realisations.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        @session('success')
            <div class="alert alert-success" role="alert">
                {{ $value }}
            </div>
        @endsession

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Edit Payment
                </div>
                <div class="float-end">
                    <a href="{{ route('realisations.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('realisations.update', $realisation->id) }}" method="post">
                    @csrf
                    @method("PUT")

                    

                    <div class="mb-3 row">
                        <label for="invoice_number" class="col-md-4 col-form-label text-md-end text-start">Customer Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('customer_name') is-invalid @enderror" id="invoice_number" name="invoice_number" value="{{ $realisation->invoice_number }}">
                            @error('inoice_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="invoice_date" class="col-md-4 col-form-label text-md-end text-start">Invoice Date</label>
                        <div class="col-md-6">
                          <input type="date" class="form-control @error('invoice_date') is-invalid @enderror" id="invoice_date" name="invoice_date" value="{{ $realisation->invoice_date }}">
                            @error('invoice_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start">Invoice Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('invoice_amount') is-invalid @enderror" id="invoice_amount" name="invoice_amount" value="{{ $realisation->invoice_amount }}">
                            @error('invoice_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="received_amount" class="col-md-4 col-form-label text-md-end text-start">Received Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('received_amount') is-invalid @enderror" id="received_amount" name="received_amount" value="{{ $realisation->received_amount }}">
                            @error('received_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                   <div class="mb-3 row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start">Balance Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('balance_amount') is-invalid @enderror" id="balance_amount" name="balance_amount" value="{{ $realisation->balance_amount }}">
                            @error('balance_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="reference_number" class="col-md-4 col-form-label text-md-end text-start">Reference Number</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('reference_number') is-invalid @enderror" id="reference_number" name="reference_number" value="{{ $realisation->reference_number }}">
                            @error('reference_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="payment_mode" class="col-md-4 col-form-label text-md-end text-start">Payment Mode</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('payment_mode') is-invalid @enderror" id="payment_mode" name="payment_mode" value="{{ $realisation->payment_mode }}">
                            @error('payment_mode')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                   
                    
                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Update">
                    </div>
                    
                </form>
            </div>
        </div>
    </div>    
</div>
    
@endsection