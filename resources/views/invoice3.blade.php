
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">

	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title></title>

	<link rel="stylesheet" href="{{ public_path('invoice.css') }}" type="text/css"> 
</head>
<body>
    <table class="table-no-border margin-top">

    <tr>
  <td class="width-80 text-right">

                <div><strong>TAX INVOICE</strong></div>
                
                
            </td>
</tr>

</table>
<table class="table-no-border">

    <tr>
        
        <td class="width-70">
            <div><strong>Company Name & Address:</strong></div>
            <div>PKS Software Private Limited</div>
                <div>Ward No. 8, Gayatri Nagar, LIG Road,</div>
                <div>Singrauli, Madhya Pradesh - 486889</div>
                <div><strong>Phone:</strong> +91-9425497450</div>
                <div><strong>Email:</strong>info@pkssoftware.com</div>
                <div><strong>GSTIN No.:</strong> 23AANCP9947K1ZN</div>
        
        </td>
             <td class="width-30 text-right">
            <div>Invoice No. {{ $invoice->invoice_number }}</div>
            <div>Invoice Date:{{ \Carbon\Carbon::parse($invoice->invoice_date)->format('M d, Y') }}</div>
            <div>Reference No: As per SoW/Email</div>
            <div>Reference Date:{{ \Carbon\Carbon::parse($invoice->ref_date)->format('M d, Y') }}</div>

            </td>
        

    </tr>

</table>
    <div class="margin-top">

    <table class="table-no-border">

        <tr>

            <td class="width-50">

                <div><strong>Customer Name & Address:</strong></div>
                <div>{{ $invoice->customer_name }}</div>
                <div>{{ $invoice->address_line1 }}</div>
                <div>{{ $invoice->address_line2 }}</div>
                <div>{{ $invoice->city }}, {{ $invoice->state }} - {{ $invoice->pin_code }}</div>
                <div><strong>Phone:</strong>{{ $invoice->phone }}</div>
                <div><strong>Email:</strong>{{ $invoice->email }}</div>
                <div><strong>GSTIN No.:</strong>{{ $invoice->gstin }}</div>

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

                    <strong>Item Code</strong>

                </th>
                <th class="width-50">

                    <strong>Item Description</strong>

                </th>
                <th class="width-10">

                    <strong>Milestone</strong>

                </th>
                <th class="width-10">

                    <strong>SAC Code</strong>

                </th>
                <th class="width-25">

                    <strong>Qty</strong>

                </th>
                <th class="width-10">

                    <strong>Unit</strong>

                </th>
                <th class="width-25">

                    <strong>Unit Price</strong>

                </th>
                <th class="width-25">

                    <strong>Total (Rs.)</strong>

            </tr>

        </thead>

        <tbody>

            @foreach($invoice_items as $items)

            <tr>

                <td class="width-10">

                    {{ $items->item_slno }}

                </td>

                <td class="width-10">

                    {{ $items->product_code }}

                </td>
                
                <td class="width-25">

                    {{ $items->product_description }}

                </td>
                <td class="width-5">

                {{ $items->milestone_number }}

                </td>
                <td class="width-25">

                    {{ $items->sac_code }}

                </td>
                <td class="width-25">

                    {{ $items->quantity }}

                </td>
                <td class="width-25">

                    {{ $items->uom }}

                </td>
                <td class="width-25">

                    {{ $items->product_price }}

                </td>
                <td class="width-25">

                    {{ $items->ext_value }}

                </td>

            </tr>
            
            @endforeach

        </tbody>

        <tfoot>

            <tr>
                <td class="width-80" colspan="8">
                    <strong>Sub Total:</strong>
                </td>
                <td class="width-50">
                
                    <div>{{ number_format($invoice->ext_value, 2) }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="8">
                    <strong>GST @18%:</strong>
                </td>
                <td class="width-50">
                    <div>{{ number_format($invoice->gst_value, 2) }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="8">
                    <strong>Total Amount :</strong>
                </td>
                <td class="width-50">
                    <div>{{ number_format($invoice->invoice_value, 2) }}</div>
                </td>
            </tr>
            
            
            

        </tfoot>

    </table>

</div>



 
<table class="table-no-border margin-top">
<div style="margin-top: 150px;"></div>
    <tr>
  <td class="width-50">

                <div><strong>Company's Bank Details:</strong></div>
                <div><strong>Bank Name:</strong> STATE BANK OF INDIA</div>
                <div><strong>A/c Number:</strong> 42208648557</div>
                <div><strong>IFSC Code.:</strong> SBIN0003767</div>
                <div><strong>Branch Name:</strong> Morwa</div>
                
            </td>
</tr>
</table>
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
