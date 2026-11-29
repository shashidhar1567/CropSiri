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
                        <h2 class="mb-0 p-1">Products</h2>
                    </div>
                </header>
                <!-- Breadcrumb-->
                <div class="bg-white">
                    <div class="container-fluid">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 py-3">
                                <li class="breadcrumb-item"><a class="fw-light" href="index.php">Home</a></li>
                                <li class="breadcrumb-item active fw-light" aria-current="page">Products</li>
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

                                            <a type="button" class="btn btn-outline-success" data-mdb-ripple-init data-mdb-ripple-color="dark" title="Add new products" href="add-products.php"><i class="fas fa-square-plus"></i></a>

                                        </div>
                                        <h3 class="h4 mb-0">Products Table</h3>

                                    </div>
                                    <div class="card-body">
                                        <div class="col-lg-3">
                                            <select class="form-select" id="inlineFormSelectPref" name="c_id" required="" onchange="filter_cat(this.value)">

                                                <option value="" selected disabled>select category</option>
                                                <option value="all">All</option>
                                                <?php
                                                $st = $admin->ret("select * from `category`");
                                                while ($r = $st->fetch(PDO::FETCH_ASSOC)) {
                                                ?>
                                                    <option value="<?php echo $r['c_id']; ?>"><?php echo $r['cname']; ?></option>

                                                <?php
                                                }

                                                ?>


                                            </select>
                                        </div>
                                        <div class="table-responsive">
                                            <table class="table mb-0 table-striped table-hover">
                                                <thead>
                                                    <tr>
                                                        <th>#</th>
                                                        <th>Name</th>

                                                        <th>Category</th>
                                                        <th>Image</th>
                                                        <th>Weight</th>
                                                        <th>Price</th>
                                                        <th>Stock</th>
                                                        <th>Description</th>


                                                        <th>Status</th>
                                                        <th>Action</th>
                                                    </tr>
                                                </thead>
                                                <tbody>
                                                    <?php
                                                    if (isset($_GET['id'])) {
                                                        $id = $_GET['id'];
                                                        if ($id == 'all') {
                                                            $stmt = $admin->ret("select * from `product` inner join `category` on product.c_id=category.c_id inner join `sub_category` on product.sc_id=sub_category.sc_id ");
                                                        } else {
                                                            $stmt = $admin->ret("select * from `product` inner join `category` on product.c_id=category.c_id inner join `sub_category` on product.sc_id=sub_category.sc_id where product.c_id='$id'");
                                                        }
                                                    } else {
                                                        $stmt = $admin->ret("select * from `product` inner join `category` on product.c_id=category.c_id inner join `sub_category` on product.sc_id=sub_category.sc_id ");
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

                                                            <th><?php echo $i++;
                                                                ?></th>
                                                            <td>


                                                                <div class="ms-3">
                                                                    <p><?php echo $row['pname']; ?></p>


                                                                </div>

                                                            </td>
                                                            <td>


                                                                <div class="ms-3">
                                                                    <p><?php echo $row['sc_name']; ?></p>
                                                                    <p class="badge-warning"><?php echo $row['cname']; ?></p>

                                                                </div>

                                                            </td>



                                                            <td><img src="../controller/<?php echo $row['sc_image']; ?>" width="150px" height="150px" style="border:3px solid #796AEE;border-radius:20px;"></td>

                                                            <td><?php echo $row['weight']; ?> <?php echo $row['unit']; ?></td>
                                                            <td><?php echo $row['price']; ?></td>
                                                            <td><?php echo $row['stock_qty']; ?></td>
                                                            <td>
                                                                <p class="badge rounded-pill badge-info"><?php echo $row['pdesc']; ?></p>
                                                            </td>
                                                            <td>
                                                                <p class="badge rounded-pill badge-dark"><?php echo $row['pstatus']; ?></p>
                                                            </td>
                                                            <td> <a type="button" class="btn btn-outline-danger" data-mdb-ripple-init data-mdb-ripple-color="dark" title="delete category" href="../controller/products.php?id=<?php echo $row['p_id'] . "&scid=" . $row['sc_id']; ?>" onclick="confirm('Are you sure want to delete?')"><i class="fas fa-trash-can"></i></a>

                                                            </td>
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
                                    window.location.href = "products.php?id=" + id;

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