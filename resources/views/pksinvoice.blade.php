<!DOCTYPE html>
<html>
<head>
    <title>PKS Software - List Of Invoices</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" >
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>{{ $date }}</p>
    
  
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Invoice Number</th>
            <th>Invoice Date</th>
            <th>Customer Name</th>
            <th>Billable Amount</th>
            <th>GST Rate</th>
            <th>GST Amount</th>
            <th>Invoice Amount</th>
            <th>Received Amount</th>
        </tr>
        @foreach($summaries as $summary)
        <tr>
            <td>{{ $summary->id }}</td>
            <td>{{ $summary->invoice_number }}</td>
            <td>{{ $summary->invoice_date }}</td>
            <td>{{ $summary->customer_name }}</td>
            <td>{{ $summary->billable_amount }}</td>
            <td>{{ $summary->gst_rate }}</td>
            <td>{{ $summary->gst_amount }}</td>
            <td>{{ $summary->invoice_amount }}</td>
            <td>{{ $summary->received_amount }}</td>
        </tr>
        @endforeach
        <tr>
           
            <td colspan="8" class="text-right"><strong>Total (Billable Amount):</strong></td>
            <td><strong>{{ $totalSum }}</strong></td>
        </tr>
        <tr>
            <td colspan="8" class="text-right"><strong>Total (GST Amount):</strong></td>
            <td><strong>{{ $totalgst }}</strong></td>
            </tr>
        <tr>
            <td colspan="8" class="text-right"><strong>Total (Invoice Amount):</strong></td>
            <td><strong>{{ $totalInvoice }}</strong></td>
        </tr>
        <tr>
            <td colspan="8" class="text-right"><strong>Total (Received Amount):</strong></td>
            <td><strong>{{ $totalReceived }}</strong></td>
        </tr>
        
    </table>
  
</body>
</html>