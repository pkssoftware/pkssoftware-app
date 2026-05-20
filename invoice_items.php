<?php
include_once 'database.php';

$sql = "SELECT id,product_code,product_name,product_description,sac_code,po_quantity,unit,unit_price,ext_value,gst_rate,gst_value, created_at, updated_at from po_items WHERE  id = 1 ";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$ord_id = $row["id"];
$invid = 'INV/'.str_pad($ord_id, 6, '0', STR_PAD_LEFT);
$item_code = $row["product_code"];
$item_name = $row["product_name"];
$item_description = $row["product_description"];

$sac_code = $row["sac_code"];
$quantity = $row["po_quantity"];
$unit = $row["unit"];
$unit_price = $row["unit_price"];

$ext_value = $row["ext_value"];
$gst_rate= $row["gst_rate"];
$gst_value = $row["gst_value"];


// Insert data into database
 

$sql = "INSERT INTO invoice_items (inv_id, item_code,item_name,item_description,sac_code, inv_quantity,unit,unit_price,ext_value, gst_rate, gst_value,  created_at, updated_at) 
VALUES ('$invid', '$item_code', '$item_name', '$item_description', '$sac_code', '$quantity', '$unit', '$unit_price',   '$ext_value', '$gst_rate', '$gst_value',   '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice Items created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
