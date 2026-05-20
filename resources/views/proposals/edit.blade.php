@extends('proposals.app')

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
                    Edit Proposal
                </div>
                <div class="float-end">
                    <a href="{{ route('proposals.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('proposals.update', $proposal->id) }}" method="post">
                    @csrf
                    @method("PUT")

                    <div class="mb-3 row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-end text-start">Customer ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" value="{{ $proposal->customer_id }}">
                            @error('customer_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                   

                    <div class="mb-3 row">
                        <label for="proposal_date" class="col-md-4 col-form-label text-md-end text-start">Proposal Date</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('proposal_date') is-invalid @enderror" id="proposal_date" name="proposal_date" value="{{ $proposal->proposal_date }}">
                            @error('proposal_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    

                    <div class="mb-3 row">
                        <label for="product_id" class="col-md-4 col-form-label text-md-end text-start">Product ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('product_id') is-invalid @enderror" id="product_id" name="product_id" value="{{ $proposal->product_id }}">
                            @error('product_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-end text-start">Quantity</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ $proposal->quantity }}">
                            @error('quantity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="unit" class="col-md-4 col-form-label text-md-end text-start">Unit</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit" value="{{ $proposal->unit }}">
                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="unit_price" class="col-md-4 col-form-label text-md-end text-start">Unit Price</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" id="unit_price" name="unit_price" value="{{ $proposal->unit_price }}">
                            @error('unit_price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="total_price" class="col-md-4 col-form-label text-md-end text-start">Total Price</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('unit_price') is-invalid @enderror" id="total_price" name="total_price" value="{{ $proposal->total_price }}">
                            @error('total_price')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="validity" class="col-md-4 col-form-label text-md-end text-start">Validity</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('validity') is-invalid @enderror" id="validity" name="validity" value="{{ $proposal->validity }}">
                            @error('validity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="completion_time" class="col-md-4 col-form-label text-md-end text-start">Completion Time</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('completion_time') is-invalid @enderror" id="completion_time" name="completion_time" value="{{ $proposal->completion_time }}">
                            @error('completion_time')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="payment_terms" class="col-md-4 col-form-label text-md-end text-start">Payment Terms</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('payment_terms') is-invalid @enderror" id="payment_terms" name="payment_terms" value="{{ $proposal->payment_terms }}">
                            @error('payment_terms')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start">Status</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('status') is-invalid @enderror" id="status" name="status" value="{{ $proposal->status }}">
                            @error('status')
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