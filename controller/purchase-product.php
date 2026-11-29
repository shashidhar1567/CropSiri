<?php
include '../config.php';
$admin = new Admin();
if (isset($_POST['pay'])) {

    $sc_id = $_POST['sc_id'];
    $fid = $_POST['fid'];
    $amt = $_POST['amt'];
    $mode = $_POST['mode'];

    $fpid = $_POST['fpid'];



    if($mode=='upi'){
          
        $st = $admin->cud("INSERT INTO `payment_farmer`(`f_id`, `amount`,  `pf_status`, `mode`, `fp_id`) VALUES ('$fid','$amt','pending','$mode','$fpid')", "saved");
    
    
    
        }else{
              
        $st = $admin->cud("INSERT INTO `payment_farmer`(`f_id`, `amount`,  `pf_status`, `mode`, `fp_id`) VALUES ('$fid','$amt','pending','$mode','$fpid')", "saved");
    
        }
        $stmt = $admin->cud("update `farmer_product` set `fp_status`='purchased',`mode`='$mode' where `fp_id`='$fpid'", "updated");

    $st = $admin->ret("select * from `stock` where `sc_id`='$sc_id'");
    $count = $st->rowCount();
    if ($count > 0) {
        $st3 = $admin->ret("select * from `stock` where `sc_id`='$sc_id'");
        $row3 = $st3->fetch(PDO::FETCH_ASSOC);
        $old_qty = $row3['total_qty'];
        $st4 = $admin->ret("select * from `farmer_product` where `fp_id`='$fpid'");
        $row4 = $st4->fetch(PDO::FETCH_ASSOC);

        $new_qty = $row4['qty_kg'];
        $new_qty = $old_qty + $new_qty;
        $stmt = $admin->cud("update `stock` set `total_qty`='$new_qty' where `sc_id`='$sc_id'", "updated");
    } else {
        $st1 = $admin->ret("select * from `farmer_product` where `fp_id`='$fpid'");
        $row = $st1->fetch(PDO::FETCH_ASSOC);
        $c_id = $row['c_id'];
        $total_qty = $row['qty_kg'];
        $st2 = $admin->cud("INSERT INTO `stock`(`c_id`, `sc_id`, `total_qty`,  `st_status`) VALUES ('$c_id','$sc_id','$total_qty','available')", "inserted");
    }





    echo "<script>alert(' Product purchased successfully.');
    window.location.href='../admin/purchase_stock.php';</script>";
}



