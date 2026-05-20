<!DOCTYPE html>
<html>
<head>
    <title>PKS Software - List Of Amount Paid</title>
    
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css" >
</head>
<body>
    <h1>{{ $title }}</h1>
    <p>{{ $date }}</p>
    
  
    <table class="table table-bordered">
        <tr>
            <th>ID</th>
            <th>Team Name</th>
            <th>Payment Date</th>
            <th>Paid Amount</th>
            
        </tr>
        @foreach($teams as $team)
        <tr>
            <td>{{ $team->id }}</td>
            <td>{{ $team->team_name }}</td>
            <td>{{ $team->payment_date }}</td>
            <td>{{ $team->paid_amount }}</td>
           
        </tr>
        @endforeach
        <tr>
           
            <td colspan="8" class="text-right"><strong>Total (Paid Amount):</strong></td>
            <td><strong>{{ $totalSum }}</strong></td>
        </tr>
        
        
    </table>
  
</body>
</html>