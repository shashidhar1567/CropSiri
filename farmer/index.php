<?php
include '../config.php';
$admin = new Admin();

if (!isset($_SESSION['f_id'])) {

  echo "<script>alert('You have not logged in.');
window.location.href='../login.php';</script>";
}

$fid = $_SESSION['f_id'];


$st = $admin->ret("select * from `sub_category`");
$rr = $st->rowCount();

$st1 = $admin->ret("select * from `farmer_product` where `f_id`='$fid'");
$r1 = $st1->rowCount();




$st5 = $admin->ret("select * from `farmer`");
$r5 = $st5->rowCount();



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
            <h2 class="mb-0 p-1">Dashboard</h2>
          </div>
        </header>
        <!-- Dashboard Counts Section-->
        <section class="pb-0">
          <div class="container-fluid">
            <div class="card mb-0">
              <div class="card-body">
                <div class="row gx-5 bg-white">
                  <!-- Item -->
                  <div class="col-xl-3 col-sm-6 py-4 border-lg-end border-gray-200">
                    <div class="d-flex align-items-center">
                      <div class="icon flex-shrink-0 bg-violet">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                          <path d="M4 11h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm10 0h6a1 1 0 0 0 1-1V4a1 1 0 0 0-1-1h-6a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zM4 21h6a1 1 0 0 0 1-1v-6a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v6a1 1 0 0 0 1 1zm13 0c2.206 0 4-1.794 4-4s-1.794-4-4-4-4 1.794-4 4 1.794 4 4 4z"></path>
                        </svg>
                      </div>
                      <div class="mx-3">
                        <h6 class="h4 fw-light text-gray-600 mb-3"><br>Category</h6>
                        <div class="progress" style="height: 4px">
                          <div class="progress-bar bg-violet" role="progressbar" style="width: 25%; height: 4px;" aria-valuenow="25" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                      <div class="number"><strong class="text-lg"><?php echo $rr; ?></strong></div>
                    </div>
                  </div>
                  <!-- Item -->
                  <div class="col-xl-3 col-sm-6 py-4 border-lg-end border-gray-200">
                    <div class="d-flex align-items-center">
                      <div class="icon flex-shrink-0 bg-red">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                          <path d="m21.484 7.125-9.022-5a1.003 1.003 0 0 0-.968 0l-8.978 4.96a1 1 0 0 0-.003 1.748l9.022 5.04a.995.995 0 0 0 .973.001l8.978-5a1 1 0 0 0-.002-1.749z"></path>
                          <path d="m12 15.856-8.515-4.73-.971 1.748 9 5a1 1 0 0 0 .971 0l9-5-.971-1.748L12 15.856z"></path>
                          <path d="m12 19.856-8.515-4.73-.971 1.748 9 5a1 1 0 0 0 .971 0l9-5-.971-1.748L12 19.856z"></path>
                        </svg>
                      </div>
                      <div class="mx-3">
                        <h6 class="h4 fw-light text-gray-600 mb-3"><br>Products</h6>
                        <div class="progress" style="height: 4px">
                          <div class="progress-bar bg-red" role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                      <div class="number"><strong class="text-lg"><?php echo $r1; ?></strong></div>
                    </div>
                  </div>
                  <!-- Item -->

                  <div class="col-xl-3 col-sm-6 py-4 border-lg-end border-gray-200">
                    <div class="d-flex align-items-center">
                      <div class="icon flex-shrink-0 bg-green">
                      <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" style="fill: rgba(0, 0, 0, 1);transform: ;msFilter:;">
                          <path d="M19 2H5a2 2 0 0 0-2 2v13a2 2 0 0 0 2 2h4l3 3 3-3h4a2 2 0 0 0 2-2V4a2 2 0 0 0-2-2zm-7 3c1.727 0 3 1.272 3 3s-1.273 3-3 3c-1.726 0-3-1.272-3-3s1.274-3 3-3zM7.177 16c.558-1.723 2.496-3 4.823-3s4.266 1.277 4.823 3H7.177z"></path>
                        </svg>
                      </div>
                      <div class="mx-3">
                        <h6 class="h4 fw-light text-gray-600 mb-3"><br>Farmers</h6>
                        <div class="progress" style="height: 4px">
                          <div class="progress-bar bg-green" role="progressbar" style="width: 70%; height: 4px;" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                      </div>
                      <div class="number"><strong class="text-lg"><?php echo $r5; ?></strong></div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </section>
        <!-- Dashboard Header Section    -->
   
        <!-- Projects Section-->

        <!-- Client Section-->

        <!-- Feeds Section-->

        <!-- Updates Section                                                -->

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
  <script src="js/charts-home.js"></script>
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