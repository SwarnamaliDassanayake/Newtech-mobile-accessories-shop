<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\home.png" />
    <title>| New Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rl="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />


</head>

<body class="background2">

    <?php include "header.php"; ?>

    <div class="container-fluid">
        <div class="row">

            <!--search-->
            <div class="col-12">
                <div class="row justify-content-center mt-md-3 mx-4">
                    <img src="resources\ntlogo.png" class="col-12 col-md-2 rounded float-start mx-1 mx-lg-4"
                        style="height:90px; width:160px;">
                    <div class="container-fluid col-12 col-md-4 mt-md-4">
                        <form class="d-flex" role="search">
                            <input class="form-control col-md-5 me-2" type="search" placeholder="Search Product"
                                aria-label="Search">
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </form>
                    </div>
                    <div
                        class="mt-2  mb-2 mb-mt-0 mt-md-1 text-center text-md-start col-12 col-md-3 mt-md-4 p-md-1 offset-md-2 offset-lg-1">
                        <a href="#" class="link-dark text-decoration-none fw-bold"
                            onclick="window.location='advanced_earch.php'">Advanced Search</a>
                    </div>
                </div>
            </div>

            <!--/search-->

            <hr />

            <div class="col-12">
                <div class="row">

                    <!-- carousel -->
                    <div class="col-12 col-md-6 d-block mx-auto mb-3">
                        <div class="row">
                            <video src="resources\One Stop Electronics _ Showroom Plan.mp4" type="video/mp4" loop
                                class="object-fit-none controls" autoplay></video>
                        </div>
                    </div>
                    <!-- /carousel -->


                    <!-- Products -->
                    <div class="col-12 mb-3">
                        <div class="row border border-danger">

                            <div class="col-12 ">
                                <div class="row justify-content-center gap-2">

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\huawei y7a phone.jpeg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Huawei y7a Smart Phone
                                            <span class="badge bg-info text-dark">New</span></h5>
                                            <span class="card-text text-primary">Rs. 49,560.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">04 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'"><i
                                                    class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\Lenovo QE03 Neckband Bluetooth Earphone.jpg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Lenovo QE03 Neckband
                                                Bluetooth
                                                Earphone
                                                <span class="badge bg-info text-dark">New</span>
                                            </h5>
                                            <span class="card-text text-primary">Rs. 5,326.50</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">52 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'">
                                                <i class="bi bi-heart-fill text-danger fs-5"></i>
                                            </button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\Smart Watch DZ09.jpeg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Smart Watch DZ09<span
                                                    class="badge bg-info">New</span></h5>
                                            <span class="card-text text-primary">Rs. 91,635.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">23 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'">
                                                <i class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\Samsung Galaxy Z flip 4 Phone.jpeg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Samsung Galaxy Z Flip4 Smart
                                                Phone<span class="badge bg-info text-dark">New</span>></h5>
                                            <span class="card-text text-primary">Rs.Rs 4,55,225.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">10 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'">
                                                <i class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\rii mini keyboard.jpg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Rii Mini Keyboard
                                            <span class="badge bg-info text-dark">New</span></h5>
                                            <span class="card-text text-primary">Rs. 55,078.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">43 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'"><i
                                                    class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\Dell XPS 13 Laptop.jpeg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Dell XPS 13 Laptop
                                            <span class="badge bg-info text-dark">New</span></h5>
                                            <span class="card-text text-primary">Rs. 8,10,450.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">18 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'"><i
                                                    class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>

                                    <div class="card col-6 col-lg-2 mt-2 mb-2 bg-black" style="width: 15rem;">
                                        <img src="resources\products\Sony Cyber-shot DSC-W830.jpg"
                                            class="card-img-top img-thumbnail mt-2" style="height: 180px;" />
                                        <div class="card-body ms-0 m-0 text-center">
                                            <h5 class="card-title fs-6 fw-bold text-light">Sony Cyber-shot DSC-W830
                                                Camera
                                                <span class="badge bg-info text-dark">New</span></h5>
                                            <span class="card-text text-primary">Rs. 68,770.00</span> <br />
                                            <span class="card-text text-warning fw-bold">In Stock</span> <br />
                                            <span class="card-text text-success fw-bold">89 Items
                                                Available</span><br /><br />
                                            <button class="col-12 btn btn-warning"
                                                onclick="window.location='single_product_view.php'">Buy Now</button>
                                            <button class="col-12 btn btn-danger mt-2"
                                                onclick="window.location='cart.php'">Add to Cart</button>
                                            <button class="col-12 btn btn-outline-dark  mt-2 border border-danger "
                                                onclick="window.location='watchlist.php'"><i
                                                    class="bi bi-heart-fill text-danger fs-5"></i></button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                           

                        </div>
                    </div>
                    <!-- /Products -->

                     <!--pages-->
                     <nav aria-label="Page navigation example">
                                <ul class="pagination justify-content-center">
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Previous">
                                            <span aria-hidden="true">&laquo;</span>
                                        </a>
                                    </li>
                                    <li class="page-item"><a class="page-link" href="#">1</a></li>
                                    <li class="page-item"><a class="page-link" href="#">2</a></li>
                                    <li class="page-item"><a class="page-link" href="#">3</a></li>
                                    <li class="page-item"><a class="page-link" href="#">4</a></li>
                                    <li class="page-item">
                                        <a class="page-link" href="#" aria-label="Next">
                                            <span aria-hidden="true">&raquo;</span>
                                        </a>
                                    </li>
                                </ul>
                            </nav>
                            <!--/pages-->

                </div>
            </div>
        </div>
    </div>

    <footer>
        <?php include "footer.php"; ?>
    </footer>

    <script src="bootstrap.bundle.js"></script>
    
</body>

</html>
