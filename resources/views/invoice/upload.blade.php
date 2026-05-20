<!DOCTYPE html>
<html>
<head>
    <title>Upload Invoice</title>
</head>
<body>
    <h1>Upload Invoice File</h1>
    <form action="{{ route('invoice.upload') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <input type="file" name="invoice_file" required>
        <button type="submit">Upload</button>
    </form>
</body>
</html>