<?php
include '../config.php';
$admin = new Admin();





?>


<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Crop-Siri</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="robots" content="all,follow">
    <!-- Google fonts - Poppins -->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Poppins:300,400,700">
    <!-- Choices CSS-->
    <link rel="stylesheet" href="vendor/choices.js/public/assets/styles/choices.min.css">
    <!-- theme stylesheet-->
    <link rel="stylesheet" href="css/style.sea.css" id="theme-stylesheet">
    <!-- Custom stylesheet - for your changes-->
    <link rel="stylesheet" href="css/custom.css">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/favicon.ico">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
</head>

<body>
    <div class="page">
        <!-- Main Navbar-->
        <?php include 'topbar.php'; ?>
        <div class="page-content d-flex align-items-stretch">
            <!-- Side Navbar -->
            <?php include 'sidebar.php'; ?>
            <div class="content-inner w-100">
                <!-- Page Header-->
                <header class="bg-white shadow-sm px-4 py-3 z-index-20">
                    <div class="container-fluid px-0">
                        <h2 class="mb-0 p-1">Orders</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Orders</li>
                            </ol>
                        </nav>
                    </div>
                </div>
                <section class="tables">
                    <div class="container-fluid">
                        <div class="row gy-4">








                            <div>
                                <div class="card mb-0">
                                    <div class="card-header">

                                        <h3 class="h4 mb-0">Order Table</h3>
                                    </div>
                                    <div class="card-body">
                                        <div class="table-responsive">
                                            <table class="table mb-0 table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Order No</th>
                                                        <th>User</th>
                                                        <th>Payment Mode</th>
                                                        <th>Grand Total</th>
                                                        <th>Status</th>
                                                        <th>Assign Order</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    $i = 0;
                                                    $st = $admin->ret("select * from `order` inner join `user` on order.u_id=user.u_id left join `delivery` on order.d_id=delivery.d_id order by order.o_id desc");
                                                    while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                                                    ?>
                                                        <tr>
                                                            <th><?php echo $i = $i + 1; ?></th>
                                                            <td><?php echo $r['order_no']; ?><br>
                                                                <?php echo $r['odate']; ?>
                                                            </td>
                                                            <td>
                                                                <div class="d-flex align-items-center">
                                                                    <img src="../assets/img/uprofile.jpeg" alt="" style="width: 45px; height: 45px" class="rounded-circle" />
                                                                    <div class="ms-3">
                                                                        <p><?php echo $r['uname']; ?><br>
                                                                            <?php echo $r['uemail']; ?></p>

                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <td><?php echo $r['mode']; ?></td>
                                                            <td><?php echo $r['grand_total']; ?></td>
                                                            <td><button class="btn btn-dark"><?php echo $r['ostatus']; ?></button></td>
                                                            <td>
                                                                <?php
                                                                if ($r['ostatus'] == 'ordered') {
                                                                ?>
                                                                    <select name="d_id" id="" class="form-control" onchange="assign(this.value,<?php echo $r['o_id']; ?>)">
                                                                        <option selected disabled>
                                                                            Select Delivery Person
                                                                        </option>
                                                                        <?php
                                                                        $stm = $admin->ret("select * from `delivery`");
                                                                        while ($rm = $stm->fetch(PDO::FETCH_ASSOC)) {
                                                                        ?>
                                                                            <option value="<?php echo $rm['d_id']; ?>"><?php echo $rm['dname']; ?></option>

                                                                        <?php
                                                                        } ?>

                                                                    </select>


                                                                <?php

                                                                } else {
                                                                ?>
                                                                    <div class="d-flex align-items-center">
                                                                        <img src="../controller/<?php echo $r['profile']; ?>" alt="" style="width: 45px; height: 45px" class="rounded-circle" />
                                                                        <div class="ms-3">
                                                                            <p><?php echo $r['dname']; ?><br>
                                                                                <?php echo $r['demail']; ?></p>

                                                                        </div>
                                                                    </div>

                                                                <?php
                                                                } ?>

                                                            </td>
                                                            <td>
                                                                <button type="button" class="btn btn-outline-info" data-mdb-ripple-init data-mdb-ripple-color="dark" title="view order" data-bs-toggle="modal" data-bs-target="#exampleModal<?php echo $r['o_id']; ?>"><i class="fa-solid fa-eye"></i></button>
                                                            </td>

                                                            <!-- Button trigger modal -->


                                                            <!-- Modal -->
                                                            <div class="modal fade" id="exampleModal<?php echo $r['o_id']; ?>" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                                                                <div class="modal-dialog" style="width: 1200px;">
                                                                    <div class="modal-content">
                                                                        <div class="modal-header">
                                                                            <h1 class="modal-title fs-5" id="exampleModalLabel" style="color: #f37a27;">Crop-Siri</h1>
                                                                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                                        </div>

                                                                        <section class="h-100 w-500 h-custom" style="background-color: #eee;margin-top:0px">
                                                                            <div class="container py-5 h-100" style="margin-top: -70px;">
                                                                                <div class="row d-flex justify-content-center align-items-center h-100">
                                                                                    <div class="col-lg-8 col-xl-12">
                                                                                        <div class="card border-top border-bottom border-3" style="border-color: #f37a27 !important;">
                                                                                            <div class="card-body p-5">

                                                                                                <p class="lead fw-bold mb-5" style="color: #f37a27;">Order Details</p>

                                                                                                <div class="row">
                                                                                                    <div class="col mb-3">
                                                                                                        <p class="small text-muted mb-1">Date</p>
                                                                                                        <p><?php echo $r['odate']; ?></p>

                                                                                                    </div>
                                                                                                    <div class="col mb-3">
                                                                                                        <p class="small text-muted mb-1">Order No.</p>
                                                                                                        <p><?php echo $r['odate']; ?></p>

                                                                                                    </div>
                                                                                                </div>

                                                                                                <div class="mx-n5 px-5 py-4" style="background-color: #f2f2f2;">
                                                                                                    <div class="row">
                                                                                                        <div class="col-md-8 col-lg-9">
                                                                                                            <h5>Product</h5>

                                                                                                        </div>
                                                                                                        <div class="col-md-4 col-lg-3">
                                                                                                            <h5>Total </h5>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                    <?php $ono = $r['order_no'];
                                                                                                    $sub = 0;
                                                                                                    $status;
                                                                                                    $s = $admin->ret("select * from `cart` inner join `product` on cart.p_id=product.p_id
                                                                     join `order` on cart.order_no=order.order_no where cart.order_no='$ono'");
                                                                                                    while ($rs = $s->fetch(PDO::FETCH_ASSOC)) {
                                                                                                        $sub = $sub + $rs['total_price'];
                                                                                                        $status = $rs['ostatus'];
                                                                                                    ?>
                                                                                                        <div class="row">
                                                                                                            <div class="col-md-8 col-lg-9">
                                                                                                                <div style="display: flex;">
                                                                                                                    <img src="../controller/<?php echo $rs['pimage']; ?>" style="width:50px;height:50px;">
                                                                                                                    <p><?php echo $rs['price'] . "X" . $rs['qty']; ?></p>

                                                                                                                </div>
                                                                                                                <p><?php echo $rs['pname']; ?></p>

                                                                                                            </div>
                                                                                                            <div class="col-md-4 col-lg-3">
                                                                                                                <p><?php echo $rs['total_price']; ?></p>

                                                                                                            </div>
                                                                                                        </div>

                                                                                                    <?php
                                                                                                    } ?>



                                                                                                </div>

                                                                                                <div class="row my-4">
                                                                                                    <div class="col-md-4 offset-md-8 col-lg-3 offset-lg-9">
                                                                                                        <p class="lead fw-bold mb-0" style="color: #f37a27;">₹<?php echo $sub; ?></p>
                                                                                                    </div>
                                                                                                </div>
                                                                                                <p class="lead fw-bold mb-4 pb-2" style="color: #f37a27;">Checkout Details</p>

                                                                                                <div class="row">
                                                                                                    <div class="col-lg-12">


                                                                                                        <div class="horizontal-timeline" style="background: #f2f2f2;padding:20px 20px 20px 20px;">
                                                                                                            <p><?php echo $r['fullname']; ?></p>
                                                                                                            <p><?php echo $r['email']; ?></p>
                                                                                                            <p><?php echo $r['address']; ?></p>
                                                                                                            <p><?php echo $r['phone']; ?></p>
                                                                                                            <p><?php echo $r['zip_code']; ?></p>

                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>

                                                                                                <p class="lead fw-bold mb-4 pb-2 mt-2" style="color: #f37a27;">Tracking Order</p>

                                                                                                <div class="row">
                                                                                                    <div class="col-lg-12">

                                                                                                        <div class="horizontal-timeline">

                                                                                                            <ul class="list-inline items d-flex justify-content-between">
                                                                                                                <?php
                                                                                                                if ($status == 'ordered' || $status == 'paid' || $status == 'assigned') {
                                                                                                                ?>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Ordered</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">Shipped</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">On the way
                                                                                                                        </p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list text-end" style="margin-right: 8px;">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">Delivered</p>
                                                                                                                    </li>

                                                                                                                <?php
                                                                                                                } else if ($status == 'shipped') {
                                                                                                                ?>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Ordered</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Shipped</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">On the way
                                                                                                                        </p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list text-end" style="margin-right: 8px;">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">Delivered</p>
                                                                                                                    </li>
                                                                                                                <?php
                                                                                                                } else if ($status == 'on the way') {
                                                                                                                ?>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Ordered</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Shipped</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">On the way
                                                                                                                        </p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list text-end" style="margin-right: 8px;">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: gray;">Delivered</p>
                                                                                                                    </li>
                                                                                                                <?php
                                                                                                                } else if ($status == 'delivered') {
                                                                                                                ?>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Ordered</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Shipped</p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">On the way
                                                                                                                        </p>
                                                                                                                    </li>
                                                                                                                    <li class="list-inline-item items-list text-end" style="margin-right: 8px;">
                                                                                                                        <p class="py-1 px-2 rounded text-white" style="background-color: #f37a27;">Delivered</p>
                                                                                                                    </li>
                                                                                                                <?php
                                                                                                                } ?>

                                                                                                            </ul>

                                                                                                        </div>


                                                                                                    </div>
                                                                                                </div>



                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        </section>


                                                                        <div class="modal-footer">
                                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>

                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </tr>

                                                    <?php
                                                    } ?>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>





                        </div>
                    </div>
                </section>
                <!-- Page Footer-->
                <?php include 'footer.php'; ?>
            </div>
        </div>
    </div>

    <script>
        function assign(did, oid) {
            window.location.href = '../controller/update-order.php?oid=' + oid + '&did=' + did

        }
    </script>
    <!-- JavaScript files-->
    <script src="vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="vendor/chart.js/Chart.min.js"></script>
    <script src="vendor/just-validate/js/just-validate.min.js"></script>
    <script src="vendor/choices.js/public/assets/scripts/choices.min.js"></script>
    <!-- Main File-->
    <script src="js/front.js"></script>
    <script>
        // ------------------------------------------------------- //
        //   Inject SVG Sprite - 
        //   see more here 
        //   https://css-tricks.com/ajaxing-svg-sprite/
        // ------------------------------------------------------ //
        function injectSvgSprite(path) {

            var ajax = new XMLHttpRequest();
            ajax.open("GET", path, true);
            ajax.send();
            ajax.onload = function(e) {
                var div = document.createElement("div");
                div.className = 'd-none';
                div.innerHTML = ajax.responseText;
                document.body.insertBefore(div, document.body.childNodes[0]);
            }
        }
        // this is set to BootstrapTemple website as you cannot 
        // inject local SVG sprite (using only 'icons/orion-svg-sprite.svg' path)
        // while using file:// protocol
        // pls don't forget to change to your domain :)
        injectSvgSprite('https://bootstraptemple.com/files/icons/orion-svg-sprite.svg');
    </script>
    <!-- FontAwesome CSS - loading as last, so it doesn't block rendering-->
    <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css" integrity="sha384-fnmOCqbTlWIlj8LyTjo7mOUStjsKC4pOpQbqyi7RrhN7udi9RwhKkMHpvLbHG9Sr" crossorigin="anonymous">
</body>

</html>