@extends('teams.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Team  Information
                </div>
                <div class="float-end">
                    <a href="{{ route('teams.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>ID#:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->id }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="team_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Team Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->team_name }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="payment_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Payment Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->payment_date }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="paid_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Paid Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->paid_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="charges_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Charges Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->charges_amount }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Rate:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->gst_rate }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->gst_amount }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Invoice Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->invoice_amount }}
                        </div>
                    </div>

                    
                    <div class="row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start"><strong>Balance Amount:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $team->balance_amount }}
                        </div>
                    </div>
                    
                     
                     
                      
        
            </div>
        </div>
    </div>    
</div>
    
@endsection