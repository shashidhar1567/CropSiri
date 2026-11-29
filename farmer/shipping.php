<?php
include '../config.php';
$admin = new Admin();


if (!isset($_SESSION['f_id'])) {

    echo "<script>alert('You have not logged in.');
  window.location.href='../register/login.php';</script>";
}

$f_id = $_SESSION['f_id'];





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

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Favicon-->
    <link rel="shortcut icon" href="img/favicon.ico">
    <!-- Tweaks for older IEs--><!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
        <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script><![endif]-->

    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="track.css">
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
                                
                                    </div>

                                    
                         

                                    </div>
                                    <div class="card-body">

                                       

                                    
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
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected' and farmer_product.f_id='$f_id'");
                                } else {
                                    $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where  farmer_product.c_id='$id' and  (farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected' and farmer_product.f_id='$f_id')");
                                }
                            } else {
                                $stmt = $admin->ret("select * from `farmer_product` inner join `category` on farmer_product.c_id=category.c_id inner join `sub_category` on farmer_product.sc_id=sub_category.sc_id inner join `farmer` on farmer_product.f_id=farmer.f_id where farmer_product.fp_status!='pending' or farmer_product.fp_status!='rejected' and farmer_product.f_id='$f_id' ");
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

                            $i = 0;
                            while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            ?>
                                                        <tr>
                                                            <th><?php echo $i = $i + 1; ?></th>
                                                     
                                                         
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
    <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#trackModal<?php echo $row['fp_id']; ?>">
        Track
    </button>
</td>
<!-- Track Modal -->
<div class="modal fade" id="trackModal<?php echo $row['fp_id']; ?>" tabindex="-1" aria-labelledby="trackModalLabel<?php echo $row['fp_id']; ?>" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="trackModalLabel<?php echo $row['fp_id']; ?>">Shipping Status - <?php echo $row['sc_name']; ?></h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
      <img class="img-fluid img-responsive rounded product-image" src="../controller/<?php echo $row['fp_image']; ?>" style="width:100px;height:100px;">
      <h6 class="mb-0 text-sm "><?php echo $row['sc_name']; ?></h6>
        <p><strong>Product:</strong> <?php echo $row['sc_name']; ?></p>
        <p><strong>Quantity:</strong> <?php echo $row['qty_kg']; ?> Kg</p>
        <p><strong>Status:</strong> <span class="text-success"><?php echo $row['fp_status']; ?></span></p>
        <p><strong>Mode:</strong> <?php echo $row['mode']; ?></p>
        <p><strong>Date:</strong> <?php echo $row['fp_date']; ?></p>
        <!-- Optional: Add shipment tracking progress here -->
       

        <section style="padding: 3em">
  
  <ol class="my-progress-bar">


  <?php
  if($row['fp_status']=='Collection Scheduled' || $row['fp_status']=='purchased'){
    ?>
    
  <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Scheduled for Collection </span>
        
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
  

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">On the Way</span>

      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Arrived for Pickup</span>
   
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Completed the Pickup </span>
      
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
   

    <?php
  }else   if($row['fp_status']=='On the Way'){
    ?>
    
  <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Scheduled for Collection </span>
        
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
  

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">On the Way</span>

      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Arrived for Pickup</span>
   
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Completed the Pickup </span>
      
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
   

    <?php
  }else  if($row['fp_status']=='Arrived for Pickup'){
    ?>
    
  <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Scheduled for Collection </span>
        
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
  

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">On the Way</span>

      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Arrived for Pickup</span>
   
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="incomplete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Completed the Pickup </span>
      
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
   

    <?php
  }else   if($row['fp_status']=='Pickup Completed'){
    ?>
    
  <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Scheduled for Collection </span>
        
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
  

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">On the Way</span>

      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Arrived for Pickup</span>
   
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>

    <li class="my-progress-bar--step" data-my-progress-bar-step="complete">
      <div class="my-progress-bar--step-wrap">
        <div class="my-progress-bar--step--symbol"></div>
        <span class="my-progress-bar--step-text">Completed the Pickup </span>
      
      </div>  
      <div class="my-progress-bar--step-track"></div>
    </li>
   

    <?php
  } ?>
 
  
</section>



      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

                                                           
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
    <!-- Bootstrap CSS -->

<!-- Bootstrap Bundle JS (with Popper) -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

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