@extends('proposals.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Proposal Information
                </div>
                <div class="float-end">
                    <a href="{{ route('proposals.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>Proposal ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->id }}
                        </div>
                    </div>

                        <div class="row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->customer_id }}
                        </div>
                    </div>
                    

                    <div class="row">
                        <label for="proposal_date" class="col-md-4 col-form-label text-md-end text-start"><strong>Proposal Date:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->proposal_date }}
                        </div>
                        </div>





                    <div class="row">
                        <label for="product_id" class="col-md-4 col-form-label text-md-end text-start"><strong>Product ID:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->product_id }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-end text-start"><strong>Quantity:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->quantity }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="unit" class="col-md-4 col-form-label text-md-end text-start"><strong>Unit :</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->unit }}
                        </div>
                    </div>

                                        <div class="row">
                        <label for="unit_price" class="col-md-4 col-form-label text-md-end text-start"><strong>Unit Price:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->unit_price }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="total_price" class="col-md-4 col-form-label text-md-end text-start"><strong>Total Price:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->total_price }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="validity" class="col-md-4 col-form-label text-md-end text-start"><strong>Validity:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->validity }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="completion_time" class="col-md-4 col-form-label text-md-end text-start"><strong>Completion Time:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->completion_time }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="payment_terms" class="col-md-4 col-form-label text-md-end text-start"><strong>Payment Terms:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->payment_terms }}
                        </div>
                    </div>    
                          <div class="row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start"><strong>Status:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $proposal->status }}
                        </div>
                    </div>

            </div>
        </div>
    </div>    
</div>
    
@endsection