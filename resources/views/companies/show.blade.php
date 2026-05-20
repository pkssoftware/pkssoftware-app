@extends('companies.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Company Information
                </div>
                <div class="float-end">
                    <a href="{{ route('companies.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    

                    <div class="row">
                        <label for="company_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Company Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->company_name }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="email" class="col-md-4 col-form-label text-md-end text-start"><strong>Email:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->email }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="phone" class="col-md-4 col-form-label text-md-end text-start"><strong>Phone:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->phone }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="country" class="col-md-4 col-form-label text-md-end text-start"><strong>Country:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->country }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="state" class="col-md-4 col-form-label text-md-end text-start"><strong>State:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->state }}
                        </div>
                    </div>
                        <div class="row">
                        <label for="city" class="col-md-4 col-form-label text-md-end text-start"><strong>City:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->city }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="address" class="col-md-4 col-form-label text-md-end text-start"><strong>Address:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->address }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="pincode" class="col-md-4 col-form-label text-md-end text-start"><strong>Pin Code:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->pincode }}
                        </div>
                    </div>
                      <div class="row">
                        <label for="pan" class="col-md-4 col-form-label text-md-end text-start"><strong>PAN:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->pan }}
                        </div>
                    </div>
                      <div class="row">
                        <label for="gstin" class="col-md-4 col-form-label text-md-end text-start"><strong>GSTIN:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $company->gstin }}
                        </div>
                    </div>
        
            </div>
        </div>
    </div>    
</div>
    
@endsection