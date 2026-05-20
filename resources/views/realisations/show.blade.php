@extends('realisations.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Realisation Information
                </div>
                <div class="float-end">
                    <a href="{{ route('realisations.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>ID#:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->id }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="invoice_number" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->invoice_number }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="invoice_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->invoice_date }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->invoice_amount }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="received_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Received Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->received_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Balance Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->balance_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="received_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Received Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->received_date }}
                        </div>
                    </div>
                        <div class="row">
                        <label for="reference_number" class="col-md-4 col-form-label text-md-end text-start"><strong>Reference Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->reference_number }}
                        </div>
                    </div>
                     
                     <div class="row">
                        <label for="payment_mode" class="col-md-4 col-form-label text-md-end text-start"><strong>Payment Mode:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $realisation->payment_mode }}
                        </div>
                    </div>
                     
                      
        
            </div>
        </div>
    </div>    
</div>
    
@endsection