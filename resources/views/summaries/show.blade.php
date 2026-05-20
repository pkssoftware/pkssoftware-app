@extends('summaries.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Invoice Summary Information
                </div>
                <div class="float-end">
                    <a href="{{ route('summaries.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>ID#:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->id }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="invoice_number" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->invoice_number }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="invoice_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->invoice_date }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="customer_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->customer_name }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="billable_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Billable Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->billable_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Rate:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->gst_rate }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->gst_amount }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->invoice_amount }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="received_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Received Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->received_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Balance Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->balance_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="expenses_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Expense Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->expenses_amount }}
                        </div>
                    </div>
                        <div class="row">
                        <label for="profit_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Profit Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $summary->profit_amount }}
                        </div>
                    </div>
                     
                     
                     
                      
        
            </div>
        </div>
    </div>    
</div>
    
@endsection