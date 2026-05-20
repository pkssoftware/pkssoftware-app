
<?php
include_once 'database.php';

$sql = "SELECT  a.id ,customer_id, proposal_date, completion_time,product_id, product_name, product_description, price, sac_code, gst_rate, quantity, unit FROM proposals a, products b, customers c WHERE a.id = 6 AND a.customer_id = c.id AND a.product_id = b.id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data - working

$id = 7; // This should be generated or retrieved from the database
$id = $row["id"];
//$invoiceno = 'INV-'.str_pad($id, 3, '0', STR_PAD_LEFT);
$sow_number = 'SOW-'.str_pad($id, 3, '0', STR_PAD_LEFT);
$customer_id = $row["customer_id"];
$item_slno = 1;
$proposal_date = $row["proposal_date"];
$product_code = $row["product_id"];
$product_name = $row["product_name"];
$product_description = $row["product_description"];
$product_price = $row["price"];
$sac_code = $row["sac_code"];
$gst_rate = $row["gst_rate"];
$quantity = $row["quantity"];
$uom = $row["unit"];
$deployment = $row["completion_time"];
$delivery_eta = $row["completion_time"];


// Insert data into database
$current_datetime = date('Y-m-d H:i:s');
$start_date = date('Y-m-d H:i:s');
$completion_date = date('Y-m-d H:i:s');




// Insert data into database
 

$sql = "INSERT INTO sowdata (sow_number, customer_id, proposal_id, proposal_date, sow_date, project_start_date, project_completion_date, project_deployment, project_delivery_eta, product_id, product_description, quantity, unit, project_cost, gst_rate, gst_value, total_cost, status,created_at, updated_at) 
VALUES ('$sow_number', '$customer_id', '$id',  '$proposal_date', '$current_datetime', '$start_date', '$completion_date', '$deployment', '$delivery_eta', '$product_code', '$product_description', '$quantity', '$uom', '$product_price', '$gst_rate', ($product_price * $gst_rate / 100), ($product_price + ($product_price * $gst_rate / 100)), 'Pending','$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "SoW created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
 



$conn->close();
 



