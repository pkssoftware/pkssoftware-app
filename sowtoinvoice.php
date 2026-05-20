<?php
include_once 'database.php';

$sql = "SELECT  sow_id,sow_date,a.product_id,product_name,product_description,price,sac_code,b.gst_rate,a.quantity,unit,milestone_number,payment_percentage FROM statements a,products b,milestones c where a.proposal_id = 4 AND a.proposal_id =c.sow_id AND milestone_number = 3 AND a.product_id = b.id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data - working

$id = 7; // This should be generated or retrieved from the database
$refno = $row["sow_id"];
//$invoiceno = 'INV-'.str_pad($id, 3, '0', STR_PAD_LEFT);
$invoice_number = 'PKS/2025-26/'.str_pad($id, 3, '0', STR_PAD_LEFT);
$item_slno = 1;
$sowdate = $row["sow_date"];
$product_code = $row["product_id"];
$product_name = $row["product_name"];
$product_description = $row["product_description"];
$product_price = $row["price"];
$sac_code = $row["sac_code"];
$gst_rate = $row["gst_rate"];
$quantity = $row["quantity"];
$uom = $row["unit"];
$milestone_number = $row["milestone_number"];
$payment_percentage = $row["payment_percentage"];
$unit_rate = $product_price * $payment_percentage * $quantity / 100;
$extvalue = $product_price * $payment_percentage * $quantity / 100;


$gst_value = $extvalue * $gst_rate * $quantity / 100;
$net_value = $extvalue + $gst_value;

// Insert data into database
$current_datetime = date('Y-m-d H:i:s');

$sql = "INSERT INTO invoice_items (invoice_number,item_slno, milestone_number, product_code, product_description, sac_code, quantity, uom, product_price, ext_value, gst_rate, gst_value, net_value, created_at, updated_at) 
VALUES ('$invoice_number','$item_slno', '$milestone_number', '$product_code', '$product_description', '$sac_code', '$quantity', '$uom', '$unit_rate', '$extvalue', '$gst_rate', '$gst_value', '$net_value', '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice Items created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";

}

$sql = "SELECT  customer_id, a.id as proposal_id, proposal_date, project_cost,  customer_name, email, phone, country, state, city, address_line1, address_line2, pin_code, pan,gstin FROM statements a, customers b WHERE a.customer_id = b.id and a.proposal_id = 4";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$proposal_dt = $row["proposal_date"];
$invoicedt = $current_datetime;
$customer_id = $row["customer_id"];
$customer_name = $row["customer_name"];
$customer_email = $row["email"];
$customer_mobile = $row["phone"];
$country = $row["country"];
$state = $row["state"];
$city = $row["city"];
$address1 = $row["address_line1"];
$address2 = $row["address_line2"];
$pincode = $row["pin_code"];
$pan = $row["pan"];
$gstin = $row["gstin"];
$pincode = $row["pin_code"];
$price = $row["project_cost"] * ($payment_percentage / 100);
$extvalue = $price ;
$gst_rate= 18;
$gst_value = $extvalue * ($gst_rate / 100);
$invoice_value = $extvalue + $gst_value;
$roundoff = round($invoice_value) - $invoice_value;
$total_advance = 0.00;
$net_total = $invoice_value - $total_advance;
$ps= 'unpaid';
$relstatus= 'open';
$amtinwords= 'Rs. ';
// Insert data into database
 

$sql = "INSERT INTO invoices (invoice_number, invoice_date,reference_no, ref_date,  customer_id, customer_name, email, phone, country, state, city, address_line1, address_line2, pin_code, pan,gstin,product_price,ext_value,gst_rate,gst_value,invoice_value,roundoff,total_advance,net_value,invoice_status,release_status,amountinwords,created_by,updated_by,created_at, updated_at) 
VALUES ('$invoice_number','$invoicedt', '$refno','$proposal_dt', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address1', '$address2', '$pincode', '$pan','$gstin','$price','$extvalue','$gst_rate','$gst_value','$invoice_value','$roundoff','$total_advance','$net_total','$ps','$relstatus','$amtinwords','admin','admin','$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
 



$conn->close();
 



