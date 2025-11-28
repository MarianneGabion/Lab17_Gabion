<?php
include 'connectdb.php';

function getAllCustomers() {
    $conn = Connect();

    $query = "
        SELECT 
            cus_code,
            cus_fname,
            cus_lname,
            cus_phone
        FROM customer
        ORDER BY cus_fname ASC
    ";

    $result = $conn->query($query);

    $data = [];
    if($result){
        while($row = $result->fetch_assoc()){
            $data[] = $row;
        }
    }

    return $data;
}
?>
