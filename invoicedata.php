<?php
include_once 'database.php';

$sql = "SELECT id as ord_id,po_id, cust_order_no, cust_order_dt, projcompletion_dt, customer_id, customer_name, email, mobile, country, state, city, address, pincode, gstin, ext_value, gst_rate, gst_value, order_value, advance_amount,order_status from podatas WHERE  id = 1 ";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$ord_id = $row["ord_id"];
$invid = 'INV/'.str_pad($ord_id, 6, '0', STR_PAD_LEFT);
$cust_orderno = $row["cust_order_no"];
$cust_orderdt = $row["cust_order_dt"];
$cust_orderref = "Through Email";
$projcompletion_dt = $row["projcompletion_dt"];
$customer_id = $row["customer_id"];
$customer_name = $row["customer_name"];
$customer_email = $row["email"];
$customer_mobile = $row["mobile"];
$country = $row["country"];
$state = $row["state"];
$city = $row["city"];
$address = $row["address"];
$pincode = $row["pincode"];
$gstin = $row["gstin"];
$extvalue = $row["ext_value"];
$gst_rate= $row["gst_rate"];
$gst_value = $extvalue * ($gst_rate / 100);
$order_value= $row["order_value"];
$invoice_value = $extvalue + $gst_value;

$advance = 5000.00;
$roundoff = 0.00;
$net_value = $order_value - $advance - $roundoff;
$invoicestatus= 'unpaid';

$amtinwords= 'Rs. ';
// Insert data into database
 

$sql = "INSERT INTO invoices (inv_id, cust_order_no, cust_order_dt, projcompletion_dt, customer_id, customer_name, email, mobile, country, state, city, address, pincode, gstin, ext_value, gst_rate, gst_value, invoice_value, total_advance,net_value,invoice_status, created_at, updated_at) 
VALUES ('$invid', '$cust_orderno', '$cust_orderdt', '$projcompletion_dt', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address', '$pincode', '$gstin',  '$extvalue', '$gst_rate', '$gst_value', '$order_value',  '$advance', '$net_value', '$invoicestatus',  '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
