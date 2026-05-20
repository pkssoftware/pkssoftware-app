@extends('milestones.app')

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
                    Edit Milestone
                </div>
                <div class="float-end">
                    <a href="{{ route('milestones.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('milestones.update', $milestone->id) }}" method="post">
                    @csrf
                    @method("PUT")

                                        <div class="mb-3 row">
                        <label for="sow_id" class="col-md-4 col-form-label text-md-end text-start">SoW ID</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('sow_id') is-invalid @enderror" id="sow_id" name="sow_id" value="{{ $milestone->sow_id }}">
                            @error('sow_id')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    
                    

                    
                    <div class="mb-3 row">
                        <label for="milestone_number" class="col-md-4 col-form-label text-md-end text-start">Milestone Number</label>
                        <div class="col-md-6">
                          <input type="number" class="form-control @error('milestone_number') is-invalid @enderror" id="milestone_number" name="milestone_number" value="{{ $milestone->milestone_number }}">
                            @error('milestone_number')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="payment_percentage" class="col-md-4 col-form-label text-md-end text-start">Payment Percentage</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('payment_percentage') is-invalid @enderror" id="payment_percentage" name="payment_percentage" value="{{ $milestone->payment_percentage }}">
                            @error('payment_percentage')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                 
                    
                    
                    <div class="mb-3 row">
                        <label for="status" class="col-md-4 col-form-label text-md-end text-start">Status</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('status') is-invalid @enderror" id="status" name="status" value="{{ $milestone->status }}">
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