<!DOCTYPE html>
<html>
<head>
    <title>PKS Software - List Of Projects</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" >
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>{{ $date }}</p>
    
  
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Customer ID</th>
            <th>Proposal Date</th>
            <th>Project Cost</th>
            
        </tr>
        @foreach($proposals as $proposal)
        <tr>
            <td>{{ $proposal->id }}</td>
            <td>{{ $proposal->customer_id }}</td>
            <td>{{ $proposal->proposal_date }}</td>
            <td>{{ $proposal->total_price }}</td>
            
        </tr>
        @endforeach
        <tr>
           
            <td colspan="8" class="text-right"><strong>Total (Project Cost):</strong></td>
            <td><strong>{{ $totalSum }}</strong></td>
        </tr>
        
        
    </table>
  
</body>
</html>