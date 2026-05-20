@extends('customers.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Customers Information
                </div>
                <div class="float-end">
                    <a href="{{ route('customers.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    <div class="row">
                        <label for="id" class="col-md-4 col-form-label text-md-end text-start"><strong>ID#:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->id }}
                        </div>
                    </div>


                    <div class="row">
                        <label for="customer_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Customer Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->customer_name }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="email" class="col-md-4 col-form-label text-md-end text-start"><strong>Email:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->email }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="phone" class="col-md-4 col-form-label text-md-end text-start"><strong>Phone:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->phone }}
                        </div>
                    </div>

                    <div class="row">
                        <label for="country" class="col-md-4 col-form-label text-md-end text-start"><strong>Country:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->country }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="state" class="col-md-4 col-form-label text-md-end text-start"><strong>State:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->state }}
                        </div>
                    </div>
                        <div class="row">
                        <label for="city" class="col-md-4 col-form-label text-md-end text-start"><strong>City:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->city }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="address_line1" class="col-md-4 col-form-label text-md-end text-start"><strong>Address Line1:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->address_line1 }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="address_line2" class="col-md-4 col-form-label text-md-end text-start"><strong>Address Line2:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->address_line2 }}
                        </div>
                    </div>
                     <div class="row">
                        <label for="pin_code" class="col-md-4 col-form-label text-md-end text-start"><strong>Pin Code:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->pin_code }}
                        </div>
                    </div>
                      <div class="row">
                        <label for="pan" class="col-md-4 col-form-label text-md-end text-start"><strong>PAN:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->pan }}
                        </div>
                    </div>
                      <div class="row">
                        <label for="gstin" class="col-md-4 col-form-label text-md-end text-start"><strong>GSTIN:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $customer->gstin }}
                        </div>
                    </div>
        
            </div>
        </div>
    </div>    
</div>
    
@endsection