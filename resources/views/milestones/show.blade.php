@extends('milestones.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Milestone Information
                </div>
                <div class="float-end">
                    <a href="{{ route('milestones.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                        
                    <div class="row">
                        <label for="sow_id" class="col-md-4 col-form-label text-md-end text-start"><strong>SOW ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $milestone->sow_id }}
                        </div>

                   

                   

                                        <div class="row">
                        <label for="milestone_number" class="col-md-4 col-form-label text-md-end text-start"><strong>Milestone Number:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $milestone->milestone_number }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="payment_percentage" class="col-md-4 col-form-label text-md-end text-start"><strong>Payment Percentage:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $milestone->payment_percentage }}
                        </div>
                    </div>
                    
                    
                          <div class="row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start"><strong>Status:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $milestone->status }}
                        </div>
                    </div>

            </div>
        </div>
    </div>    
</div>
    
@endsection