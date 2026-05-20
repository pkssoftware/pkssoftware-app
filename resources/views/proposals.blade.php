<!DOCTYPE html>

<html>

<head>

	<meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title></title>

	<link rel="stylesheet" href="{{ public_path('invoice.css') }}" type="text/css"> 

</head>

<body>

  <table class="table-no-border">

    <tr>
     <td class="width-30 text-right">

            <h2>PROPOSAL</h2>

        </td>

    </tr>

</table>

<table class="table-no-border">

    <tr>

        <td class="width-70">
                <div><strong>Company Name and Address:</strong></div>
                <div>PKS Software Private Limited  </div>
                <div>Ward No. 8, Gayatri Nagar, LIG Road,</div>
                <div>Singrauli, Dist. Singrauli (Madhya Pradesh)-486889</div>
                <div><strong>Phone:</strong> 9425497450</div>
                <div><strong>Email:</strong> info@pkssoftware.com</div>
                <div><strong>Website:</strong> pkssoftware.com</div>
                <div><strong>GSTIN:</strong> 23AANCP9947K1ZN</div>

                  

            

        </td>

        

            
            <td class="width-30 text-right">
            <div>Proposal No. {{ $proposals->id}}</div>
            <div>Proposal Date:{{ \Carbon\Carbon::parse($proposals->proposal_date)->format('M d, Y') }}</div>
            <div>Reference No: As per Email/Verbal</div>
            <div>Reference Date:{{ \Carbon\Carbon::parse($proposals->proposal_date)->format('M d, Y') }}</div>
             

            

        </td>

    </tr>

</table>

  

<div class="margin-top">

    <table class="table-no-border">

        <tr>

            <td class="width-50">
                @foreach($customers as $customer)
                <div><strong>Customer Name & Address:</strong></div>
                <div>{{ $customer->customer_name }}</div>
                <div>{{ $customer->address_line1 }}</div>
                <div>{{ $customer->address_line2 }}</div>
                <div>{{ $customer->city }}, {{ $customer->state }} - {{ $customer->pin_code }}</div>
                <div><strong>Phone:</strong>{{ $customer->phone }}</div>
                <div><strong>Email:</strong>{{ $customer->email }}</div>
                <div><strong>GSTIN No.:</strong>{{ $customer->gstin }}</div>
                @endforeach
                  

            </td>

            
        </tr>

    </table>

</div>

  

<div>

    <table class="product-table">

        <thead>

            <tr>

                <th class="width-10">
                    <strong>Sl. No.</strong>
                </th>

                <th class="width-25">
                    <strong>Product ID</strong>
                </th>
                <th class="width-50">
                    <strong>Product Description</strong>
                </th>
                <th class="width-10">
                    <strong>Quantity</strong>
                </th>
                <th class="width-10">
                    <strong>Unit</strong>
                </th>

                <th class="width-50">
                    <strong>Unit Price (INR)</strong>
                </th>

            </tr>

        </thead>

        <tbody>

            @foreach($products as $items)

            <tr>

                <td class="width-10">

                    1

                </td>

                <td class="width-10">

                    {{ $proposals->product_id }}

                </td>
                
                <td class="width-25">

                    {{ $items->product_description }}

                </td>
                
                
                <td class="width-25">

                    {{ $proposals->quantity }}

                </td>
                <td class="width-25">

                    {{ $proposals->unit }}

                </td>
                <td class="width-25">

                    {{ $items->price }}

                </td>
                

            </tr>
            
            @endforeach

        </tbody>

        <tfoot>

            
        
            

        </tfoot>

    </table>

</div>
<div class="margin-top">
    <table class="table-no-border">
        <tr>
            <td class="width-50">
                <div><strong>Terms and Conditions</strong></div>
                <div>1. Prices proposed are exclusive of GST@ 18%.</div>
                <div>2. Payment Terms: 100% advance along with the order.</div>
                <div>3. Validity: This proposal is valid for a period of 10 days from the date of issue.</div>
                <div>4. Delivery: Delivery will be made within 10-12 weeks from the date of receipt of the purchase order.</div>
                <div>5. Support : Standard support will be provided for a period of 1 month.</div>
                <div>6. Other Cost : Purchase of any additional services or products will be at the prevailing market rates.</div>
                </td>
                   </tr>

    </table>
</div>
<div class="margin-top">
    <table class="table-no-border">
        <tr>
            <td class="width-50">
                <div><strong>Banking Details of the Company</strong></div>
                <div>Beneficiary Name : PKS Software Private Limited</div>
                <div>Bank A/c Number : 4228648557.</div>
                <div>IFSC Code : SBIN0003767</div>
                <div>Bank Name : STATE BANK OF INDIA</div>
                <div></div>
                </td>
                   </tr>

    </table>
</div>

  

<div class="footer-div">

    <table class="table-no-border margin-top">
<div style="margin-top: 50px;"></div>
    <tr>
  <td class="width-80 text-right">

                <div><strong>for PKS Software Private Limited</strong></div>
                <div><strong></div>
                <div style="margin-top: 40px;"></div>
                <div><strong>Authorised Signatory</strong></div>
                
            </td>
</tr>
</table>

</div>

  

</body>

</html>