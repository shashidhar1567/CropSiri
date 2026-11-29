<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['submit'])) {
    $fp_id = $_POST['fpid'];
    $fid = $_POST['fid'];
    $feed = $_POST['feed'];
    $rating = $_POST['ratings'];
    $st = $admin->cud("INSERT INTO `feedback` (`fp_id`,`f_id`,`feed`,`rating`)VALUES('$fp_id','$fid','$feed','$rating')", "saved");
    echo "<script>
    alert(
        'Feedback Sent Successfully'
    );window.location.href='../farmer/payments.php';</script>";
}
