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
<h1>Export Data to Excel File</h1>
<br>
<div class="form-group">
<a href="{{ url('/') }}/export/xlsx" class="btn btn-success">Export to .xlsx</a>
<a href="{{ url('/') }}/export/xls" class="btn btn-primary">Export to .xls</a>
</div>
<table class="table table-striped table-bordered ">
<thead>
<tr>
<th>Id</th>
<th>SOW Number</th>
<th>Customer Id</th>
<th>Proposal Id</th>
<th>Proposal Date</th>
<th>SOW Date</th>
<th>Project Start Date</th>
<th>Project Completion Date</th>
<th>Project Deployment</th>
<th>Project Delivery ETA</th>
<th>Product Id</th>
<th>Product Description</th>
<th>Quantity</th>
<th>Unit</th>
<th>Project Cost</th>
<th>GST Rate</th>   
<th>GST Value</th>
<th>Total Cost</th>
<th>Status</th>
<th>Created At</th> 
<th>Updated At</th>

</tr>
</thead>
<tbody>
@foreach($sowdata as $sowDetails)
<tr>
<td>{{ $sowDetails->id }}</td>
<td>{{ $sowDetails->sow_number }}</td>
<td>{{ $sowDetails->customer_id }}</td>
<td>{{ $sowDetails->proposal_id }}</td>
<td>{{ $sowDetails->proposal_date }}</td>
<td>{{ $sowDetails->sow_date }}</td>
<td>{{ $sowDetails->project_start_date }}</td>
<td>{{ $sowDetails->project_completion_date }}</td>
<td>{{ $sowDetails->project_deployment }}</td>
<td>{{ $sowDetails->project_delivery_eta }}</td>
<td>{{ $sowDetails->product_id }}</td>
<td>{{ $sowDetails->product_description }}</td>
<td>{{ $sowDetails->quantity }}</td>
<td>{{ $sowDetails->unit }}</td>
<td>{{ $sowDetails->project_cost }}</td>
<td>{{ $sowDetails->gst_rate }}</td>
<td>{{ $sowDetails->gst_value }}</td>
<td>{{ $sowDetails->total_cost }}</td>
<td>{{ $sowDetails->status }}</td>
<td>{{ $sowDetails->created_at }}</td>
<td>{{ $sowDetails->updated_at }}</td>
</tr>
@endforeach
</tbody>
</table>
{{ $sowdata->links() }}
</div>
</body>
</html>