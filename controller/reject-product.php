<?php
include '../config.php';
$admin = new Admin();
if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $stmt = $admin->cud("update `farmer_product` set `fp_status`='rejected' where `fp_id`='$id'", "updated");

    echo "<script>alert(' Product rejected successfully.');
    window.location.href='../admin/purchase_stock.php';</script>";
}
