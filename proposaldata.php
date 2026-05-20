<?php
include_once 'database.php';

$sql = "SELECT customer_id,customer_name, email,phone, country, state, city, address_line1,address_line2, pin_code, pan,gstin,proposal_number,proposal_date FROM proposals a, customers b WHERE a.customer_id = b.customer_id and a.id = 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$orderid = 'PO'.str_pad($proposal_id, 6, '0', STR_PAD_LEFT);
$proposalno = $row["proposal_number"];
$proposaldt = $row["proposal_date"];
$orderdt = $current_datetime;
$cust_orderref = "Through Email";
$cust_orderdt = date('Y-m-d H:i:s');
$projcompletion_time = $row["completion_time"];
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
$gstin = $row["gstin"];
$extvalue = $row["total_price"];
$gst_rate= 18.00;
$gst_value = $extvalue * ($gst_rate / 100);
$total_value = $extvalue + $gst_value;
$roundoff = round($total_value) - $total_value;
$total_advance = 5000.00;
$net_total = $total_value - $total_advance;
$ps= 'unpaid';
$relstatus= 'open';
$amtinwords= 'Rs. ';
// Insert data into database
 

$sql = "INSERT INTO podatas (po_id, cust_order_no, cust_order_dt, projcompletion_dt, customer_id, customer_name, email, mobile, country, state, city, address_line1, address_line2, pin_code, gstin, ext_value, gst_rate, gst_value, order_value, advance_amount,order_status, created_at, updated_at) 
VALUES ('$orderid','$cust_orderno', '$orderdt', '$projcompletion_time', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address1', '$address2', '$pincode', '$gstin',  '$extvalue', '$gst_rate', '$gst_value', '$total_value', '$roundoff', '$total_advance', '$net_total', '$ps', '$relstatus', '$amtinwords', '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Order created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";
}
 

$sql = "SELECT po_id, item_slno, product_id, product_description, hsn_code, quantity, uom, product_price, ext_value, gst_rate, gst_value, net_value FROM poitems where po_id = 2";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$po_id = $row["po_id"];
$item_slno = $row["item_slno"];
$product_id = $row["product_id"];
$product_description = $row["product_description"];
$quantity = $row["quantity"];
$uom = $row["uom"];
$product_price = $row["product_price"];
$extvalue = $row["ext_value"];
$hsn_code = $row["hsn_code"];
$gst_rate = $row["gst_rate"];
$gst_value = $row["gst_value"];
$net_value = $extvalue + $gst_value;

// Insert data into database
$current_datetime = date('Y-m-d H:i:s');

$sql = "INSERT INTO invoice_items (invoice_id, item_slno, product_id, product_description, hsn_code, quantity, uom, product_price, ext_value, gst_rate, gst_value, net_value, created_at, updated_at) 
VALUES ('$po_id','$item_slno', '$product_id', '$product_description', '$hsn_code', '$quantity', '$uom', '$product_price', '$extvalue', '$gst_rate', '$gst_value', '$net_value', '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice Items created successfully";
} else {
echo "Error: " . $sql . "<br>" . $conn->error;
}

}
} else {
echo "0 results";

}

$conn->close();
 



