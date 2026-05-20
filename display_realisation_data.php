
<?php 
// Server credentials  
$servername = "localhost"; 
$username = "root"; 
$password = ""; 
$dbname = "pkssoftware"; 
 
// Creating mysql connection 
$conn = new mysqli($servername, $username, $password, $dbname); 
 
// Checking mysql connection 
if ($conn->connect_error) { 
  die("Connection failed: " . $conn->connect_error); 
} 
 
// Writing a mysql query to retrieve data  
$sql = "SELECT realisations.id,  realisations.invoice_number, realisations.invoice_date, realisations.invoice_amount, realisations.received_amount, realisations.balance_amount FROM realisations "; 
$result = $conn->query($sql); 
 
if ($result->num_rows > 0) { 
  // Show each data returned by mysql 
  while($row = $result->fetch_assoc()) { 


 echo $row["id"] . ","   . $row["invoice_number"] . "," . $row["invoice_date"] . "," . $row["invoice_amount"] . "," . $row["received_amount"] . "," . $row["balance_amount"] . "\n";


  } 
} else { 
  echo "0 results"; 
} 
 
// Closing mysql connection 
$conn->close(); 
?> 