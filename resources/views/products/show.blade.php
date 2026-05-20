@extends('products.app')

@section('content')

<div class="row justify-content-center mt-3">
    <div class="col-md-8">

        <div class="card">
            <div class="card-header">
                <div class="float-start">
                    Product Information
                </div>
                <div class="float-end">
                    <a href="{{ route('products.index') }}" class="btn btn-primary btn-sm">&larr; Back</a>
                </div>
            </div>
            <div class="card-body">

                    

                    <div class="row">
                        <label for="product_name" class="col-md-4 col-form-label text-md-end text-start"><strong>Product Name:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $product->product_name }}
                        </div>
                    </div>
                        <div class="row">
                        <label for="product_description" class="col-md-4 col-form-label text-md-end text-start"><strong>Product Description:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $product->product_description }}
                        </div>
                    </div>
        

                    <div class="row">
                        <label for="price" class="col-md-4 col-form-label text-md-end text-start"><strong>Price:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $product->price }}
                        </div>
                    </div>
                    
                    <div class="row">
                        <label for="sac_code" class="col-md-4 col-form-label text-md-end text-start"><strong>SAC Code:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $product->sac_code }}
                        </div>
                    </div>
                    <div class="row">
                        <label for="gst_rate" class="col-md-4 col-form-label text-md-end text-start"><strong>GST Rate:</strong></label>
                        <div class="col-md-6" style="line-height: 35px;">
                            {{ $product->gst_rate }}
                        </div>
                    </div>


            </div>
        </div>
    </div>    
</div>
    
@endsection