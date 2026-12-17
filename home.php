<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\home.png" />
    <title>| New Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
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
                            onclick="window.location='advanced_search.php'">Advanced Search</a>
                    </div>
                </div>
            </div>

            <!--/search-->

            <hr />

            <div class="col-12">
                <div class="row">

                    <!-- carousel -->
                    <div class="col-12 d-none d-md-block mb-3">
                        <div class="row">

                            <div id="carouselExampleIndicators" class=" offset-2 col-8 carousel slide carousel-fade"
                                data-bs-ride="true">
                                <div class="carousel-indicators">
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="0" class="active" aria-current="true"
                                        aria-label="Slide 1"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="1" aria-label="Slide 2"></button>
                                    <button type="button" data-bs-target="#carouselExampleIndicators"
                                        data-bs-slide-to="2" aria-label="Slide 3"></button>
                                </div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active">
                                        <img src="resources\sliding\shopping.jpeg" class="d-block col-12 sliding" />
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources\sliding\easypay.jpeg" class="d-block col-12 sliding" />
                                    </div>
                                    <div class="carousel-item">
                                        <img src="resources\sliding\items.jpeg" class="d-block col-12 poster sliding" />
                                    </div>
                                </div>
                                <button class="carousel-control-prev" type="button"
                                    data-bs-target="#carouselExampleIndicators" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Previous</span>
                                </button>
                                <button class="carousel-control-next" type="button"
                                    data-bs-target="#carouselExampleIndicators" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">Next</span>
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- /carousel -->

                    <!-- category name -->
                    <div class="col-12 mt-3 mb-3">
                        <a href="#" class="text-decoration-none link-dark fs-3 fw-bold">Cell Phones, Smart Watches &
                            Accessories</a> &nbsp;&nbsp;
                        <a href="#" class="text-decoration-none link-dark fs-6"
                            onclick="window.location='products.php'">&nbsp;All Products &nbsp; &rarr;</a>
                    </div>
                    <!-- /category name -->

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
                                                SmartWatch<span class="badge bg-info text-dark">New</span></h5>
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
                                                <span class="badge bg-info text-black">New</span>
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
                                                    class="badge bg-info text-dark">New</span></h5>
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
                                                Phone<span class="badge bg-info text-black">New</span></h5>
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
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Products -->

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
