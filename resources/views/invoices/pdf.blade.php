    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
              <title>Invoice</title>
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
            <div>Invoice No: PKS/2025-26/004</div>
            <div>Invoice Date: 01-12-2025</div>
            <div>Reference No: As per SoW</div>
            <div>Reference Date: 14-07-2025</div>
            <div><strong>Place of Supply:</strong> {{ $invoice->state }}</div>
            </td>
    </tr>
    </table>
    <div class="margin-top">
    <table class="table-no-border">
        <tr>
            <td class="width-50">
                <div><strong>Customer Name & Address:</strong></div>
                <div><p> {{ $invoice->customer_name }}</p></div>
                <div><p> {{ $invoice->address }}</p></div>
                <div><p> {{ $invoice->city }}</p></div>
                <div><p> {{ $invoice->state }}</p></div>
                <div><p> {{ $invoice->pincode }}</p></div>
                <div><strong>Phone: </strong>{{ $invoice->mobile }}</div>
                <div><strong>Email: </strong>{{ $invoice->email }}</div>
                <div><strong>GSTIN No.: </strong>{{ $invoice->gstin }}</div>
            </td>
            <td class="width-50 text-right">
                <div><strong>Billing Address:</strong></div>
                <div><p> {{ $invoice->customer_name }}</p></div>
                <div><p> {{ $invoice->address }}</p></div>
                <div><p> {{ $invoice->city }}</p></div>
                <div><p> {{ $invoice->state }}</p></div>
                <div><p> {{ $invoice->pincode }}</p></div>
                <div><strong>Phone: </strong>{{ $invoice->mobile }}</div>
                <div><strong>Email: </strong>{{ $invoice->email }}</div>
                <div><strong>GSTIN No.: </strong>{{ $invoice->gstin }}</div>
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

                <th class="width-10">

                    <strong>Item Code</strong>

                </th>
                <th class="width-10">

                    <strong>Item Description</strong>

                </th>
                <th class="width-10">

                    <strong>SAC Code</strong>

                </th>
                <th class="width-10">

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
            @foreach($invoiceItems as $index => $item)
            <tr>
                <td class="width-10 text-center">{{ $index + 1 }}</td>
                <td class="width-10 text-center">{{ $item->item_code }}</td>
                <td class="width-10 text-center">{{ $item->item_description }}</td>
                <td class="width-10 text-center">{{ $item->sac_code }}</td>
                <td class="width-10 text-center">{{ $item->inv_quantity }}</td>
                <td class="width-10 text-center">{{ $item->unit }}</td>
                <td class="width-25 text-center">{{ $item->unit_price }}</td>
                <td class="width-25 text-center">{{ $item->ext_value }}</td>
            </tr>
            @endforeach
           

        </tbody>

        <tfoot>

            <tr>
                <td class="width-80" colspan="7">
                    <strong>Sub Total:</strong>
                </td>
                <td class="width-50">
                
                    <div>{{ $invoice->ext_value }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>GST @18%:</strong>
                </td>
                <td class="width-50">
                    <div>{{ $invoice->gst_value }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>Total Amount :</strong>
                </td>
                <td class="width-50">
                    <div>{{ $invoice->invoice_value }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>Less Advance :</strong>
                </td>
                <td class="width-50">
                    <div>{{ $invoice->total_advance }}</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>Net Payable Amount :</strong>
                </td>
                <td class="width-50">
                    <div>{{ $invoice->net_value }}</div>
                </td>
            </tr>
            

        </tfoot>

    </table>

</div>

        
    </body>
    </html>