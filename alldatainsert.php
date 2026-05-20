<?php
include_once 'database.php';

$sql = "SELECT po_id, customer_id, order_no, order_dt, proposal_no, proposal_dt, projcompletion_dt, ext_value, gst_rate, gst_value, po_value, customer_name, email, mobile, country, state, city, address, pincode, gstin FROM podatas a, customers b WHERE a.customer_id = b.id and po_id = 2";
$result = $conn->query($sql);

if ($result->num_rows > 0) {

 while($row = $result->fetch_assoc()) {
// Collect and sanitize form data
$current_datetime = date('Y-m-d H:i:s');
$invoiceid = $row["po_id"];
$invoiceno = $row["proposal_no"];
$invoicedt = $current_datetime;
$cust_orderno = "Through Email";
$cust_orderdt = $row["proposal_dt"];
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
$total_value = $extvalue + $gst_value;
$roundoff = round($total_value) - $total_value;
$total_advance = 5000.00;
$net_total = $total_value - $total_advance;
$ps= 'unpaid';
$relstatus= 'open';
$amtinwords= 'Rs. ';
// Insert data into database
 

$sql = "INSERT INTO invoices (invoice_id, invoice_no, invoice_date, cust_order_no, cust_order_dt, projcompletion_dt, customer_id, customer_name, email, mobile, country, state, city, address, pincode, gstin, ext_value, gst_rate, gst_value, total_value, round_off, total_advance, net_total, status, release_status, amountinwords, created_at, updated_at) 
VALUES ('$invoiceid','$invoiceno', '$invoicedt', '$cust_orderno', '$cust_orderdt', '$projcompletion_dt', '$customer_id', '$customer_name', '$customer_email', '$customer_mobile', '$country', '$state', '$city', '$address', '$pincode', '$gstin',  '$extvalue', '$gst_rate', '$gst_value', '$total_value', '$roundoff', '$total_advance', '$net_total', '$ps', '$relstatus', '$amtinwords', '$current_datetime', '$current_datetime')";
if ($conn->query($sql) === TRUE) {
echo "Invoice created successfully";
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
 



