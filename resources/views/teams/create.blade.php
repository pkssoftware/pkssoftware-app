@extends('teams.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Add New Team Payment
                </div>
                <div class="float-end">
                    <a href="{{ route('teams.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">
                <form action="{{ route('teams.store') }}" method="post">
                    @csrf

                    

                    <div class="mb-3 row">
                        <label for="team_name" class="col-md-4 col-form-label text-md-end text-start">Team Name</label>
                        <div class="col-md-6">
                          <input type="text" class="form-control @error('team_name') is-invalid @enderror" id="team_name" name="team_name" value="{{ old('team_name') }}">
                            @error('team_name')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3 row">
                        <label for="payment_date" class="col-md-4 col-form-label text-md-end text-start">Payment Date</label>
                        <div class="col-md-6">
                          <input type="date" class="form-control @error('payment_date') is-invalid @enderror" id="payment_date" name="payment_date" value="{{ old('payment_date') }}">
                            @error('payment_date')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="paid_amount" class="col-md-4 col-form-label text-md-end text-start">Paid Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('paid_amount') is-invalid @enderror" id="paid_amount" name="paid_amount" value="{{ old('paid_amount') }}">
                            @error('paid_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="charges_amount" class="col-md-4 col-form-label text-md-end text-start">Charges Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('charges_amount') is-invalid @enderror" id="charges_amount" name="charges_amount" value="{{ old('charges_amount') }}">
                            @error('charges_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                     <div class="mb-3 row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start">GST Rate</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_rate') is-invalid @enderror" id="gst_rate" name="gst_rate" value="{{ old('gst_rate') }}">
                            @error('gst_rate')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="gst_amount" class="col-md-4 col-form-label text-md-end text-start">GST Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('gst_amount') is-invalid @enderror" id="gst_amount" name="gst_amount" value="{{ old('gst_amount') }}">
                            @error('gst_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>



                    <div class="mb-3 row">
                        <label for="invoice_amount" class="col-md-4 col-form-label text-md-end text-start">Invoice Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('invoice_amount') is-invalid @enderror" id="invoice_amount" name="invoice_amount" value="{{ old('invoice_amount') }}">
                            @error('invoice_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                     

                     <div class="mb-3 row">
                        <label for="balance_amount" class="col-md-4 col-form-label text-md-end text-start">Balance Amount</label>
                        <div class="col-md-6">
                          <input type="number" step="0.01" class="form-control @error('balance_amount') is-invalid @enderror" id="balance_amount" name="balance_amount" value="{{ old('balance_amount') }}">
                            @error('balance_amount')
                                <span class="text-danger">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    
                     
                                        
                    
                    <div class="mb-3 row">
                        <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Add Payment">
                    </div>
                    
                </form>
            </div>
        </div>
    </div>    
</div>
    
@endsection