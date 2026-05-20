<!DOCTYPE html>
<html>
<head>
    <title>Invoice</title>
    <style>
        body { font-family: sans-serif; }
        .invoice-header { text-align: center; }
        .invoice-details { margin-top: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 8px; }
    </style>
</head>
<body>
    <div class="invoice-header">
        <h1>Invoice #{{ $invoice->id }}</h1>
    </div>
    <div class="invoice-details">
        <p><strong>Customer Name:</strong> {{ $invoice->customer_name }}</p>
        <p><strong>Amount:</strong> ${{ number_format($invoice->amount, 2) }}</p>
        <p><strong>Date:</strong> {{ $invoice->invoice_date->format('Y-m-d') }}</p>
    </div>
    {{-- Add more invoice details as needed --}}
</body>
</html>