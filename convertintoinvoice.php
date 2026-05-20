<?php
include_once 'database.php';

$sql = "SELECT  sow_date, a.product_code, product_description,quantity,unit,milestone_number,payment_percentage, payment_amount,payment_gst_percentage, payment_gst_amount,payment_total_amount FROM milestones a, products b where a.proposal_id = 6 AND milestone_number = 1 AND a.product_code = b.id";
$result = $conn->query($sql);
if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$invoiceid = uniqid();
$item_slno = 1;
$sowdate = $row["sow_date"];
$product_code = $row["product_code"];
$product_description = $row["product_description"];
$quantity = $row["quantity"];
$uom = $row["unit"];
$milestone_number = $row["milestone_number"];
$payment_percentage = $row["payment_percentage"];
$product_price = $row["payment_amount"];
$extvalue = $row["payment_amount"];
$sac_code = 998313;
$gst_rate = $row["payment_gst_percentage"];
$gst_value = $row["payment_gst_amount"];
$net_value = $row["payment_total_amount"];

// Insert data into database
$current_datetime = date('Y-m-d H:i:s');

$sql = "INSERT INTO invoice_items (invoice_id, item_slno, milestone_number, product_code, product_description, sac_code, quantity, uom, product_price, ext_value, gst_rate, gst_value, net_value, created_at, updated_at) 
VALUES ('$invoiceid','$item_slno', '$milestone_number', '$product_code', '$product_description', '$sac_code', '$quantity', '$uom', '$product_price', '$extvalue', '$gst_rate', '$gst_value', '$net_value', '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice Items created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";

}

$sql = "SELECT  customer_id, a.id as proposal_id, proposal_date, unit_price,  customer_name, email, phone, country, state, city, address_line1, address_line2, pin_code, pan,gstin FROM proposals a, customers b WHERE a.customer_id = b.id and a.id = 6";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');

$invoiceno = $row["proposal_id"];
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
$price = $row["unit_price"] * ($payment_percentage / 100);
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
 

$sql = "INSERT INTO invoices (invoice_id, invoice_no, invoice_date,reference_no, ref_date,  customer_id, customer_name, email, phone, country, state, city, address_line1, address_line2, pin_code, pan,gstin,product_price,ext_value,gst_rate,gst_value,invoice_value,roundoff,total_advance,net_value,invoice_status,release_status,amountinwords,created_by,updated_by,created_at, updated_at) 
VALUES ('$invoiceid','$invoiceno','$invoicedt', '$invoiceno','$proposal_dt', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address1', '$address2', '$pincode', '$pan','$gstin','$price','$extvalue','$gst_rate','$gst_value','$invoice_value','$roundoff','$total_advance','$net_total','$ps','$relstatus','$amtinwords','admin','admin','$current_datetime', '$current_datetime')";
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
 



