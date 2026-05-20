<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>PKS Software </title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" crossorigin="anonymous">
</head>
<body>   



<div class="container">
<h1>Export Invoice Data to Excel File</h1>
<br>
<div class="form-group">
<a href="{{ url('/') }}/export/xlsx" class="btn btn-success">Export to .xlsx</a>
<a href="{{ url('/') }}/export/xls" class="btn btn-primary">Export to .xls</a>
</div>
<table class="table table-striped table-bordered ">
<thead>
<tr>
<th>Id</th>
<th>Invoice Number</th>
<th>Invoice Date</th>
<th>Reference Number</th>
<th>Ref Date</th>
<th>Customer_id</th>
<th>Customer Name</th>
<th>Email</th>
<th>Phone</th>
<th>Country</th>
<th>State</th>
<th>City</th>
<th>Address Line 1</th>
<th>Address Line 2</th>
<th>Pin Code</th>
<th>Created At</th>
<th>Updated At</th>
</tr>


</tr>
</thead>
<tbody>
@foreach($invoices as $invoice)
<tr>
<td>{{ $invoice->id }}</td>
<td>{{ $invoice->invoice_number }}</td>
<td>{{ $invoice->invoice_date }}</td>
<td>{{ $invoice->reference_no }}</td>
<td>{{ $invoice->ref_date }}</td>    
<td>{{ $invoice->customer_id }}</td>
<td>{{ $invoice->customer_name }}</td>
<td>{{ $invoice->email }}</td>
<td>{{ $invoice->phone }}</td>
<td>{{ $invoice->country }}</td>
<td>{{ $invoice->state }}</td>
<td>{{ $invoice->city }}</td>
<td>{{ $invoice->address_line1 }}</td>
<td>{{ $invoice->address_line2 }}</td>
<td>{{ $invoice->pin_code }}</td>
<td>{{ $invoice->created_at }}</td>
<td>{{ $invoice->updated_at }}</td>
</tr>
@endforeach
</tbody>
</table>
{{ $invoices->links() }}
</div>
</body>
</html>