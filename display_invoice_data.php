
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
$sql = "SELECT invoices.id, customers.customer_name, invoices.invoice_number, invoices.invoice_date, invoices.invoice_value,payment_status FROM invoices, customers WHERE invoices.customer_id = customers.id "; 
$result = $conn->query($sql); 
 
if ($result->num_rows > 0) { 
  // Show each data returned by mysql 
  while($row = $result->fetch_assoc()) { 


 echo $row["id"] . "," . $row["customer_name"] . "," . $row["invoice_number"]."," . $row["invoice_date"] . "," . $row["invoice_value"] . "," . $row["payment_status"] . "\n";


  } 
} else { 
  echo "0 results"; 
} 
 
// Closing mysql connection 
$conn->close(); 
?> 