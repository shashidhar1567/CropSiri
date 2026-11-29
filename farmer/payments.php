<?php
include '../config.php';
$admin = new Admin();


$fid = $_SESSION['f_id'];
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
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <!-- MDB -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.min.css" rel="stylesheet" />
    <!-- MDB -->
    <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/mdb-ui-kit/7.1.0/mdb.umd.min.js"></script>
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
                        <h2 class="mb-0 p-1">Payments</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Payments</li>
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
                                    
                                        <h3 class="h4 mb-0">Payments</h3>

                                    </div>
                                    <div class="card-body">
                                   
                                        <div class="table-responsive">
                                            <table class="table mb-0 table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Date</th>

                                                        <th>Product</th>
                                                     
                                                        <th>Amount</th>
                                                        <th>Mode</th>
                                                      

                                                        <th>Status</th>


                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                   
                                                        $stmt = $admin->ret("select * from `payment_farmer` inner join `farmer_product` on payment_farmer.fp_id=farmer_product.fp_id inner join `sub_category` on sub_category.sc_id=farmer_product.sc_id inner join category on category.c_id=sub_category.c_id where payment_farmer.f_id='$fid' ");
                                                    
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
                                                            <th><?php echo $i++; ?></th>
                                                            <td>


                                                                <div class="ms-3">
                                                                    <p><?php echo $row['pf_date']; ?></p>
                                                                   

                                                                </div>

                                                            </td>
                                                            <td>


                                                                <div class="ms-3">
                                                                    <p><?php echo $row['sc_name']; ?></p>
                                                                    <p class="badge-warning"><?php echo $row['cname']; ?></p>

                                                                </div>

                                                            </td>




                                                            <td>Rs.<?php echo $row['amount']; ?>
                                                                <p class="badge-warning">(<?php echo $row['qty_kg']; ?>Kg)</p>
                                                            </td>
                                                        
                                                            <td><?php echo $row['mode']; ?>
                                                               </td>

                                                        
                                                        
                                                            <td>
                                                                <!-- <p class="badge rounded-pill badge-dark"></p> -->
                                                                <a class="btn btn-outline-info btn-sm mt-2" type="button"><?php echo $row['pf_status']; ?></a>
                                                              
                                                            </td>
                                                            <?php
                                                            if ($row['pf_status'] == 'pending') {
                                                            ?>
                                                                <td> <a type="button" class="btn btn-outline-danger" data-mdb-ripple-init data-mdb-ripple-color="dark" title="reject Uploads" href="../controller/payment.php?id=<?php echo $row['pf_id'].'&status=reject'; ?>" onclick="confirm('Are you sure want to reject?')"><i class="fas fa-close"></i></a>


                                                                <a type="button" class="btn btn-outline-success" data-mdb-ripple-init data-mdb-ripple-color="dark" title="approve Uploads" href="../controller/payment.php?id=<?php echo $row['pf_id'].'&status=approve'; ?>" onclick="confirm('Are you sure want to approve?')"><i class="fas fa-check"></i></a>

                                                                </td>

                                                            <?php

                                                            }else{
                                                                ?>
                                                                <td>

  <!-- Feedback Button -->
  <button type="button" class="btn btn-outline-warning" data-bs-toggle="modal" data-bs-target="#feedbackModal" title="Give Feedback">
        <i class="fas fa-message"></i>
    </button>

    <!-- Feedback Modal -->
    <div class="modal fade" id="feedbackModal" tabindex="-1" aria-labelledby="feedbackModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="feedbackModalLabel">Give Your Feedback</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="feedbackForm" method="post" action="../controller/feedback.php">
                        <div class="mb-3">
                            <label for="feedbackMessage" class="form-label">Your Feedback</label>
                            <textarea class="form-control" id="feedbackMessage" rows="3" name="feed" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label for="feedbackRating" class="form-label">Rating</label>
                            <select class="form-select" id="feedbackRating" name="ratings" required="">
                                <option value="" selected >Select Option</option>
                                <option value="5">⭐️⭐️⭐️⭐️⭐️</option>
                                <option value="4">⭐️⭐️⭐️⭐️</option>
                                <option value="3">⭐️⭐️⭐️</option>
                                <option value="2">⭐️⭐️</option>
                                <option value="1">⭐️</option>
                            </select>

                            <input type="hidden" name="fid" value="<?php echo $fid;?>">
                            <input type="hidden" name="fpid" value="<?php echo $row['fp_id'];?>">
                        </div>
                        <button type="submit" name="submit" class="btn btn-primary">Submit Feedback</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap & JavaScript -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>



</td>

                                                               <?php
                                                            }
                                                            ?>
    

                                                        </tr>


                                                    <?php
                                                    }
                                                    ?>


                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <script>
                                function filter_cat(id) {
                                    window.location.href = "farmer-Payments.php?id=" + id;

                                }
                            </script>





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