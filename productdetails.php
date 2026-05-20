<?php
include_once 'database.php';

$sql = "SELECT a.id as proposal_id,proposal_number,proposal_date,b.product_code as product_code,product_name,product_description,quantity,price FROM proposals a, products b WHERE a.product_code = b.product_code and a.id = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$proposal_id = $row["proposal_id"];
$orderid = 'PO/'.str_pad($proposal_id, 6, '0', STR_PAD_LEFT);
$proposal_no = $row["proposal_number"];
$proposal_dt = $row["proposal_date"];
$cust_orderdt = $current_datetime;
$cust_orderno = 'CO'.str_pad($proposal_id, 6, '0', STR_PAD_LEFT);
$sac_code = '998313';
$quantity = $row["quantity"];
$unit = 'Lot';
$unit_price = $row["price"];
$product_code = $row["product_code"];
$product_name = $row["product_name"];
$product_description = $row["product_description"];
$ext_value = $unit_price * $quantity;
$gst_rate= 18.00;
$gst_value = $unit_price * ($gst_rate / 100);
$order_value = $ext_value + $gst_value;

// Insert data into database
 

$sql = "INSERT INTO po_items (po_id,product_code,product_name,product_description,sac_code,po_quantity,unit,unit_price,ext_value,gst_rate,gst_value, created_at, updated_at) 
VALUES ('$orderid',  '$product_code',  '$product_name', '$product_description', '$sac_code', '$quantity', '$unit',  '$unit_price','$ext_value', '$gst_rate', '$gst_value','$current_datetime',  '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "PO Items created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
