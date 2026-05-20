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
            <div>Invoice No: INV/002</div>
            <div>Invoice Date:May 1, 2026</div>
            <div>Reference No: As per SoW</div>
            <div>Reference Date:Nov 24, 2025</div>
            <div>AMC Duration: May 1, 2026 to Apr 30, 2027</div>

            </td>
        

    </tr>

</table>

  

<div class="margin-top">

    <table class="table-no-border">

        <tr>

            <td class="width-50">

                <div><strong>Customer Name & Address:</strong></div>
                <div>MIRACLE WORLD REAL ESTATE LLP</div>
                <div>Floor No. 9, Office No. 906 & 907, Geras Imperium Alpha</div>
                <div>Grand Road Kharadi, </div>
                <div>Pune, Maharashtra - 411014</div>
                <div><strong>Phone:</strong>+91-7030756931</div>
                <div><strong>Email:</strong>info@miracleworldllp.com</div>
                <div><strong>GSTIN No.:</strong>27ACDFM3663J1ZZ</div>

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

            @foreach($data as $value)

            <tr>

                <td class="width-10">

                    {{ $value['slno'] }}

                </td>

                <td class="width-10">

                    {{ $value['itemcode'] }}

                </td>
                
                <td class="width-25">

                    {{ $value['description'] }}

                </td>
                <td class="width-25">

                    {{ $value['saccode'] }}

                </td>
                <td class="width-25">

                    {{ $value['quantity'] }}

                </td>
                <td class="width-25">

                    {{ $value['unit'] }}

                </td>
                <td class="width-25">

                    {{ $value['unitprice'] }}

                </td>
                <td class="width-25">

                    {{ $value['totalvalue'] }}

                </td>

            </tr>

            @endforeach

        </tbody>

        <tfoot>

            <tr>
                <td class="width-80" colspan="7">
                    <strong>Sub Total:</strong>
                </td>
                <td class="width-50">
                
                    <div>48,750.00</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>GST @18%:</strong>
                </td>
                <td class="width-50">
                    <div>8,775.00</div>
                </td>
            </tr>
            <tr>
                <td class="width-80" colspan="7">
                    <strong>Total Amount :</strong>
                </td>
                <td class="width-50">
                    <div>57,525.00</div>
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

    <tr>
  <td class="width-80 text-right">

                <div><strong>for PKS Software Private Limited</strong></div>
                <div><strong></div>
                <div style="margin-top: 40px;"></div>
                <div><strong>Authorised Signatory</strong></div>
                
            </td>
</tr>
</table>


</body>

</html>