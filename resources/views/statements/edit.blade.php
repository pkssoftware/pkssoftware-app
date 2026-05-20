@extends('statements.app')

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
                    Edit Statement Of Work
                </div>
                <div class="float-end">
                    <a href="{{ route('statements.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('statements.update', $statement->id) }}" method="post">
                    @csrf
                    @method("PUT")

                    <div class="mb-3 row">
                        <label for="customer_id" class="col-md-4 col-form-label text-md-end text-start">Customer ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('customer_id') is-invalid @enderror" id="customer_id" name="customer_id" value="{{ $statement->customer_id }}">
                            @error('customer_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="proposal_id" class="col-md-4 col-form-label text-md-end text-start">Proposal ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('proposal_id') is-invalid @enderror" id="proposal_id" name="proposal_id" value="{{ $statement->proposal_id }}">
                            @error('proposal_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                   

                    <div class="mb-3 row">
                        <label for="proposal_date" class="col-md-4 col-form-label text-md-end text-start">Proposal Date</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('proposal_date') is-invalid @enderror" id="proposal_date" name="proposal_date" value="{{ $statement->proposal_date }}">
                            @error('proposal_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="mb-3 row">
                        <label for="sow_date" class="col-md-4 col-form-label text-md-end text-start">SOW Date</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('sow_date') is-invalid @enderror" id="sow_date" name="sow_date" value="{{ $statement->sow_date }}">
                            @error('sow_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="project_deployment_date" class="col-md-4 col-form-label text-md-end text-start">Project Deployment Date</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('project_deployment_date') is-invalid @enderror" id="project_deployment_date" name="project_deployment_date" value="{{ $statement->project_deployment_date }}">
                            @error('project_deployment_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="project_completion_date" class="col-md-4 col-form-label text-md-end text-start">Project Completion Date</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('project_completion_date') is-invalid @enderror" id="project_completion_date" name="project_completion_date" value="{{ $statement->project_completion_date }}">
                            @error('project_completion_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="product_id" class="col-md-4 col-form-label text-md-end text-start">Product ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('product_id') is-invalid @enderror" id="product_id" name="product_id" value="{{ $statement->product_id }}">
                            @error('product_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="quantity" class="col-md-4 col-form-label text-md-end text-start">Quantity</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('quantity') is-invalid @enderror" id="quantity" name="quantity" value="{{ $statement->quantity }}">
                            @error('quantity')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="unit" class="col-md-4 col-form-label text-md-end text-start">Unit</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('unit') is-invalid @enderror" id="unit" name="unit" value="{{ $statement->unit }}">
                            @error('unit')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="project_cost" class="col-md-4 col-form-label text-md-end text-start">Project Cost</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('project_cost') is-invalid @enderror" id="project_cost" name="project_cost" value="{{ $statement->project_cost }}">
                            @error('project_cost')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start">GST Rate</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_rate') is-invalid @enderror" id="gst_rate" name="gst_rate" value="{{ $statement->gst_rate }}">
                            @error('gst_rate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="gst_value" class="col-md-4 col-form-label text-md-end text-start">GST Value</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_value') is-invalid @enderror" id="gst_value" name="gst_value" value="{{ $statement->gst_value }}">
                            @error('gst_value')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="total_cost" class="col-md-4 col-form-label text-md-end text-start">Total Cost</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('total_cost') is-invalid @enderror" id="total_cost" name="total_cost" value="{{ $statement->total_cost }}">
                            @error('total_cost')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    

                    <div class="mb-3 row">
                        <label for="completion_time" class="col-md-4 col-form-label text-md-end text-start">Completion Time</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('completion_time') is-invalid @enderror" id="completion_time" name="completion_time" value="{{ $statement->completion_time }}">
                            @error('completion_time')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="payment_terms" class="col-md-4 col-form-label text-md-end text-start">Payment Terms</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('payment_terms') is-invalid @enderror" id="payment_terms" name="payment_terms" value="{{ $statement->payment_terms }}">
                            @error('payment_terms')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start">Status</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('status') is-invalid @enderror" id="status" name="status" value="{{ $statement->status }}">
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