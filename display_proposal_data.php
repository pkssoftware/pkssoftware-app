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
$sql = "SELECT proposals.id, customers.customer_name, proposals.proposal_date, proposals.unit_price FROM proposals, customers WHERE proposals.customer_id = customers.id"; 
$result = $conn->query($sql); 
 
if ($result->num_rows > 0) { 
  // Show each data returned by mysql 
  while($row = $result->fetch_assoc()) { 


 echo $row["id"] . "," . $row["customer_name"] . "," . $row["proposal_date"]."," . $row["unit_price"] . "\n";


  } 
} else { 
  echo "0 results"; 
} 
 
// Closing mysql connection 
$conn->close(); 
?> 