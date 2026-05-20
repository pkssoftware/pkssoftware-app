@extends('statements.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    SOW Information
                </div>
                <div class="float-end">
                    <a href="{{ route('statements.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>Proposal ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->id }}
                        </div>
                    </div>

                        <div class="row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->customer_id }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="proposal_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Proposal ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->proposal_id }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="proposal_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Proposal Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->proposal_date }}
                        </div>
                        </div>
                    <div class="row">
                        <label for="sow_date" class="col-md-4 col-form-label text-md-end text-start"><strong>SOW Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->sow_date }}
                        </div>
                        </div>
                        <div class="row">
                        <label for="project_deployment_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Project Deployment Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->project_deployment_date }}
                        </div>
                        </div>

                        <div class="row">
                        <label for="project_completion_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Project Completion Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->project_completion_date }}
                        </div>
                        </div>



                    <div class="row">
                        <label for="product_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Product ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->product_id }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-end text-start"><strong>Quantity:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->quantity }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="unit" class="col-md-4 col-form-label text-md-end text-start"><strong>Unit :</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->unit }}
                        </div>
                    </div>

                                        <div class="row">
                        <label for="project_cost" class="col-md-4 col-form-label text-md-end text-start"><strong>Project Cost:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->project_cost }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Rate:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->gst_rate }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="gst_value" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Value:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->gst_value }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="total_cost" class="col-md-4 col-form-label text-md-end text-start"><strong>Total Cost:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->total_cost }}
                        </div>
                    </div>

                    
                    <div class="row">
                        <label for="completion_time" class="col-md-4 col-form-label text-md-end text-start"><strong>Completion Time:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->completion_time }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="payment_terms" class="col-md-4 col-form-label text-md-end text-start"><strong>Payment Terms:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->payment_terms }}
                        </div>
                    </div>    
                          <div class="row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start"><strong>Status:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $statement->status }}
                        </div>
                    </div>

            </div>
        </div>
    </div>    
</div>
    
@endsection