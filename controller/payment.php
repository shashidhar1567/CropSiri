<?php
include '../config.php';
$admin = new Admin();
if (isset($_GET['id'])) {

    $id=$_GET['id'];
    $status=$_GET['status'];

    $stmt=$admin->cud("UPDATE `payment_farmer` SET `pf_status`='$status' WHERE `pf_id`='$id'","saved");



   

    echo "<script>
    alert(
        'Payment made Successfully'
    );window.location.href='../farmer/payments.php';</script>";
}
