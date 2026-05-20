<?php
include_once 'database.php';

$sql = "SELECT customer_id,customer_name, email,phone, country, state, city, address, postal_code, pan,gstin,a.id as proposal_id,proposal_number,proposal_date,total_price FROM proposals a, customers b WHERE a.customer_id = b.id and a.id = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$proposal_id = $row["proposal_id"];
$orderid = 'PO'.str_pad($proposal_id, 6, '0', STR_PAD_LEFT);
$cust_orderno = "As per proposal";
$proposalno = $row["proposal_number"];
$proposaldt = $row["proposal_date"];
$cust_orderdt = $current_datetime;
$cust_orderref = "Through Email";
$projcompletion_dt = $current_datetime;
$customer_id = $row["customer_id"];
$customer_name = $row["customer_name"];
$customer_email = $row["email"];
$customer_mobile = $row["phone"];
$country = $row["country"];
$state = $row["state"];
$city = $row["city"];
$address = $row["address"];
$pincode = $row["postal_code"];
$gstin = $row["gstin"];
$extvalue = $row["total_price"];
$gst_rate= 18.00;
$gst_value = $extvalue * ($gst_rate / 100);
$order_value = $extvalue + $gst_value;
$advance = 5000.00;
$roundoff = 0.00;
$total_value = $order_value;
$ps= 'unpaid';
$orderstatus= 'open';
$amtinwords= 'Rs. ';
// Insert data into database
 

$sql = "INSERT INTO podatas (po_id, cust_order_no, cust_order_dt, projcompletion_dt, customer_id, customer_name, email, mobile, country, state, city, address, pincode, gstin, ext_value, gst_rate, gst_value, order_value, advance_amount,order_status, created_at, updated_at) 
VALUES ('$orderid', '$cust_orderno', '$cust_orderdt', '$projcompletion_dt', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address', '$pincode', '$gstin',  '$extvalue', '$gst_rate', '$gst_value', '$order_value',  '$advance',  '$orderstatus',  '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Order created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
