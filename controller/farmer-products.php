<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {

    $c_id = $_POST['c_id'];
    $f_id = $_POST['f_id'];
    $fp_desc = $_POST['fp_desc'];
    $sc_id = $_POST['sc_id'];
    $qty_kg = $_POST['qty_kg'];
    $total_price = $_POST['total_price'];



    $path = "uploads/" . basename($_FILES['image']['name']);
    move_uploaded_file($_FILES['image']['tmp_name'], $path);

    $stmt = $admin->cud("INSERT INTO `farmer_product`( `c_id`, `sc_id`, `qty_kg`, `total_price`, `fp_image`, `f_id`,`fp_status`, `fp_desc`) VALUES ('$c_id','$sc_id','$qty_kg','$total_price','$path','$f_id','uploaded','$fp_desc')", "saved");

    echo "<script>alert('Product Uploaded Successfully.');
    window.location.href='../farmer/farmer-products.php';</script>";
}

if (isset($_GET['id'])) {
    $fp_id = $_GET['id'];
    $stmt = $admin->cud("DELETE FROM `farmer_product` WHERE `fp_id`='$fp_id'", "deleted");

    echo "<script>alert('Your Product deleted successfully.');
    window.location.href='../farmer/farmer-products.php';</script>";
}






if (isset($_POST['status'])) {
    $pid = $_POST['pid'];
    $st = $_POST['st'];






        $stmt = $admin->cud("UPDATE `farmer_product` SET `fp_status`='$st' WHERE `fp_id`='$pid'", "updated");

        echo "<script>alert(' Shipping Status Updated!!.');
        window.location.href='../admin/shipping.php';</script>";
  
}
