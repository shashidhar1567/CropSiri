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
                        <h2 class="mb-0 p-1">Product Shipping</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Product Shipping</li>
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
                                        <div class="card-close">


                                        </div>
                                        <div style="display: flex;align-items-center;jsutify-content:center;gap:400px;">
                                        <h3 class="h4 mb-0">Product Shipping</h3>
                                        <select class="form-control" name="c_id" required="" onchange="filter_cat(this.value)">
                                        <option selected disabled>select category</option>
                                        <option value="all">All</option>
                                        <?php
                                        $st = $admin->ret("select * from `category`");
                                        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $r['c_id']; ?>"><?php echo $r['cname']; ?></option>

                                        <?php
                                        }

                                        ?>

                                        <?php ?>
                                    </select>
                                    </div>

                                    
                         

                                    </div>
                                    <div class="card-body">

                                         <select class="form-control" name="c_id" required="" onchange="filter_cat(this.value)">
                                        <option selected disabled>select category</option>
                                        <option value="all">All</option>
                                        <?php
                                        $st = $admin->ret("select * from `category`");
                                        while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                                        ?>
                                            <option value="<?php echo $r['c_id']; ?>"><?php echo $r['cname']; ?></option>

                                        <?php
                                        }

                                        ?>

                                        <?php ?>
                                    </select>

                                    
                            <script>
                                function filter_cat(id) {
                                    window.location.href = "shipping.php?id=" + id;

                                }
                            </script>

                                        <div class="table-responsive">

                                        
                                            <table class="table mb-0 table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                  
                                                        <th>Farmer</th>
                                                        <th>Contact</th>
                                                        <th>Product</th>
                                                        <th>Quantity</th>
                                                        <th>Total Amount</th>
                                                        <th>Mode</th>
                                                        <th>Date</th>
                                                        <th>Status</th>
                                                        <th>Action</th>
                                           
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                <?php
                            if (isset($_GET['id'])) {
                                $id = $_GET['id'];
                                if ($id == 'all') {
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected'");
                                } else {
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where  farmer_product.c_id='$id' and  (farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected')");
                                }
                            } else {
                                $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected' ");
                            }
                            $count = $stmt->rowCount();
                            if ($count == 0) {
                            ?><tr>
                                    <td>


                                        <div class="ms-3">
                                            <p style="color: red;">No records found</p>

                                        </div>

                                    </td>
                                </tr>
                            <?php
                            }

                            $i = 1;
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                                                        <tr>
                                                            <th><?php echo $i = $i + 1; ?></th>
                                                     
                                                            <td>
                                                                <div style="display: flex;flex-direction:column;align-items:flex-start;">

                                                                <?php
                                                                if($row['profile']==''){
                                                                    ?>

                                                                    
<img src="img/user.png" width="50" height="50" style="border-size:2px;border-radius:20px;border-color:beige">
<br> <span><?php echo $row['fname']; ?></span>

                                                                    <?php
                                                                }else{
                                                                    ?>
                                                                    
                                                                <img class="img-fluid img-responsive rounded product-image" src="../controller/<?php echo $row['profile']; ?>" style="width:50px;height:50px;">
                                                                <br>
                                                                <span><?php echo $row['fname']; ?></span>

                                                                    <?php
                                                                } ?>


                                                            
                                                                </div>
                                                            </td>

                                                            <td>

                                                            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB4AAAAeCAYAAAA7MK6iAAAAAXNSR0IArs4c6QAAATxJREFUSEvtltENwjAMRK+bwCYwCTAJMAkwCWwCmwAP4SpYoaZpBB/UP62a9M53ttM2+lE0P+LVSPw1573VM0lrSVxrxknSQdLeQFPiiaRzTbYM1lTShecp8eaplufbygngIrEy1V3EJFIjvKAH7jti1qgHyh/WFMbR9Qt4ITFckM4LyOmXXaZJQ2LULhOVbW0+UM5EoNSCjrYpCYkpAZYs7paTvTUcCXVZj8o0YSO6JhidVlvtyRQwIyd71Htyby3r7GM/0ZuYlwDFOiP3oDlrfXJFxFarnI2s2YxaOXJjOIgYYF/3tNfofrPW9+BgYgB93b31ucavQpxazz31jKIqcUSWro/ELx8JThxGxsaij5XRXhu57JHpD4oIrGS9/Rr6Xx9Uk52dUiXguXeYb9S2cz7+3tayNsT5P6tvJEpbH0Ww25AAAAAASUVORK5CYII=" style="width:20px;height:20px;"/><?php echo $row['femail']; ?><br>
                                                            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB4AAAAeCAYAAAA7MK6iAAAAAXNSR0IArs4c6QAAAUJJREFUSEvtltFNw0AMhv9uUiahTAJMQjtJ20lgExiFfhKurIuduyaW+kD9Eim5+LPPv3230Z1scyeuHmC/82+SPiSdLy/31SXJtvooCbDZoRoegT8l7YIMS+EtGCDgzMrgt4J/qmregreSvjtCAv5+KcfXGsEtAcMDfKoE4ysTl3HI9GUNlH8jVbet5Bkl0AycKbsMmoEzgbG9qwTlty6bXIxIxqU3xISoSiwDR1mPtBEBEyBrZ23uWGRWIzRvOHxKPFo3DA2ZOTBZA27nNo6pt8+qbcEuvHcRAI5Tnm3mHJeIDS1Ehwrr09neA/PzyBidq2cIHwEbPMq8pyH7PumIUbDB7VYyCrR1E1HeAjYnUY/3ApkcKkvAPvvXQHhtEOHgWQr2ztn+578AWnWn870C7IOwtrNnOturwb1aX7//P/AvHP48H6wtsPUAAAAASUVORK5CYII=" style="width:20px;height:20px;"/>
                                            <?php echo $row['fphone']; ?><br>
                                            <img src="data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAB4AAAAeCAYAAAA7MK6iAAAAAXNSR0IArs4c6QAAAaBJREFUSEvFlu1NAzEMht1N6CTAJJRJgEmgkwCTwCbAI8Un4zqx3T9nqaqul/iJv97mIDvZYSeuXAu+E5EbEfk2n1YMXTCwVxEBbO1DRB7HIUoH6IK/RqSRc6K/r8I74GcReUrCefl7z7rUOuD3IMUeQMqJOrUOeJVmCyr5LC0aXitg6nxMwxVpjdNuNSaQrKtL0eKok2rWr+a41FRahi5Y952GkPCMcLxV6trtQJ1LO58oF+OFESljpIayfWaHWUVsm8l36wr8M07AnvNMUCJwVEcvhzMwvxMxPtRCKfVgNtC5dhMy6Gu4ihgfvEde9QAXcA+2srjS3RVYDw2UJlR9/yenHqz1IUK6dWYVsO61vbI1ogXbEUEISM/KtCSZaNjyheDwZAtyNGbRcpudbeZtxHZBluqOXtDlZBPbMnltc1XBFrpsLupBZ9sxiMYpA1OGW3NxoF9I86ZwMwGxcCBsZBNSqE3Hsx6Qb/3469EFFIczyfQzmEUYvW9LpnWiKvRQuG9ZtZtqtC7q/C1qWvVO7fVYy1HKTgdcclhdtBv4F6bQaR/fvd6yAAAAAElFTkSuQmCC" style="width:20px;height:20px;"/>
                                            <?php echo $row['faddress']; ?>
                                                            </td>
                                                            <td>

                                                            <img class="img-fluid img-responsive rounded product-image" src="../controller/<?php echo $row['fp_image']; ?>" style="width:100px;height:100px;">
                                                            <h6 class="mb-0 text-sm "><?php echo $row['sc_name']; ?></h6>

                                                            </td>

                                                                 <td>

                                                                 <?php echo $row['qty_kg']; ?>
                                                                 <br>
                                                                 <span class="btn text-warning">
                                                                 (₹<?php echo $row['price_kg']; ?>/ Kg)</span>


                                                            </td>

                                                            <td>
                                                            <span class="btn text-danger">₹<?php echo $row['total_price']; ?></span>
                                                            </td>
                                                        
                                                            <td>

                                                                <h6 class="mb-0 text-sm "><?php echo $row['mode']; ?></h6><br>



                                                            </td>

                                                            <td>

<h6 class="mb-0 text-sm "><?php echo $row['fp_date']; ?></h6><br>



</td>

<td>
                                                            <span class="btn text-success"><?php echo $row['fp_status']; ?></span>
                                                            </td>


                                                            <td>

                                                            <form action="../controller/farmer-products.php" method="post">

                                                            <input type="hidden" name="pid" value="<?php echo $row['fp_id']; ?>">
                                                                <select name="st" id="" class="form-control">
                                                                    <option value="" selected disabled>update status</option>
                                                                    <option value="Collection Scheduled">Collection Scheduled</option>
                                                                    <option value="On the Way">On the Way</option>
                                                                    <option value="Arrived for Pickup">Arrived for Pickup</option>
                                                                    <option value="Pickup Completed">Pickup Completed</option>
                                                                </select>


                                                                <button  type="submit" class="btn btn-warning mt-2" name="status">update</button>

                                                                </form>
                                                            </td>
                                                           
                                                    </tr>
                                                    <?php } ?>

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