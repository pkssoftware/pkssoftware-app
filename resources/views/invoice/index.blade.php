<!DOCTYPE html>
<html>
<head>
    <title>Invoice List</title>
    <style>
        table, th, td { border: 1px solid #000; border-collapse: collapse; padding: 8px; }
    </style>
</head>
<body>
    <h1>All Invoices</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Invoice Number</th>
                <th>Invoice Date</th>
                <th>Amount</th>
                <th>Type of Invoice</th>
                <th>Created At</th>
            </tr>
        </thead>
        <tbody>
            @foreach($invoices as $invoice)
            <tr>
                <td>{{ $invoice->id }}</td>
                <td>{{ $invoice->invoice_number }}</td>
                <td>{{ $invoice->invoice_date }}</td>
                <td>{{ $invoice->amount }}</td>
                <td>{{ $invoice->type_of_invoice }}</td>
                <td>{{ $invoice->created_at }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>