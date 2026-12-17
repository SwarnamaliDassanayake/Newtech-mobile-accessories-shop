<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\cart.png" />
    <title>| New Tech</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body class="background2">

    <header>
        <?php include "header.php"; ?>
    </header>

    <div class="container-fluid ">
        <div class="row">

            <div class="col-12 border border-1 border-danger">
                <div class="row">
                    <div class="col-12 rounded mb-2">
                        <div class="row">

                            <div class="col-12 mt-2">
                                <label class="form-label fs-1 text4">Cart
                                    <i class="bi bi-cart4"></i>
                                </label>
                            </div>

                            
                                <hr class="col-12 col-md-8"/>
                            

                            <!--search-->
                            <div class="col-12">
                                <div class="row justify-content-start  offset-md-1">
                                    <div class="container-fluid col-7">
                                        <form class="d-flex col-12 mx-md-6" role="search">
                                            <input class="form-control  me-2" type="search" placeholder="Search Product"
                                                aria-label="Search">
                                            <button class="btn btn-outline-success" type="submit">Search</button>
                                        </form>
                                    </div>
                                    <div class="text-end text-md-start col-5">
                                        <button type="submit" class="btn btn-outline-danger" onclick="remove();">
                                            <i class="bi bi-trash3"></i> Delet All</button>
                                    </div>
                                </div>
                            </div>
                            <!--/search-->

                        </div>
                    </div>

                   
                        <hr class="col-12" />
                

                    <!-- have Products -->
                    <div class="card mb-3 col-12 bg-black text-center text-md-start" style="width: 36rem;"
                        id="fullviwe">
                        <div class="row g-0">
                            <div class="col-md-4 mt-2 mb-1">
                                <img src="resources\products\Sony Cyber-shot DSC-W830.jpg"
                                    class="img-fluid rounded-center bg-warning rounded item1" style="height: 13rem;" />
                            </div>
                            <div class="col-md-7">
                                <div class="card-body">
                                    <h5 class="card-title fs-3 fw-bold text-warning">Sony Cyber-shot DSC-W830 Camera</h5>
                                    <span class="fs-5 fw-bold  text-light">Colour : black</span><br />
                                    <span class="fs-5 fw-bold  text-light">Condition : Brandnew</span>&nbsp;<br />
                                    <span class="fs-5 fw-bold  text-light">Price : </span>&nbsp;
                                    <span class="fs-5 fw-bold  text-light">Rs. Rs. 68,770.00</span><br />
                                    <div class="col-6 offset-3 offset-md-0">
                                        <span class="fs-5 fw-bold text-light">Quantity : </span>&nbsp;&nbsp;
                                        <input type="number" class="form-control offset-md-1" min="0" />
                                    </div>
                                </div>
                            </div>
                            <div class="col-12 mb-3 text-center mx-md-2">
                                <div class="btn-group" role="group" aria-label="Basic outlined example">
                                    <button type="button" class="btn btn-outline-primary"
                                        onclick="window.location='single_product_view.php'">
                                        <i class="bi bi-bag-check"> Buy Now</i>
                                    </button>
                                    <button type="button" class="btn btn-outline-danger" onclick="remove();">
                                        <i class="bi bi-trash3"> Remove</i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- /have Products -->

                <!-- empty -->
                <div class="col-12 border border-danger mb-3 border-1 d-none" id="emptyviwe">
                    <div class="row">
                        <div class="col-12 mx-auto mt-2">
                            <img src="resources\icons\add-cart.png" class="rounded mx-auto d-block" style="width: 350px;">
                        </div>
                        <div class="col-12 text-center mt-1">
                            <label class="form-label fs-2 fw-bold text2">You have no items in your cart
                                yet.</label>
                        </div>
                        <div class="col-10 offset-1 col-md-6 d-grid mb-3 offset-md-3">
                            <a href="home.php" class="btn btn-outline-danger fs-4 fw-bold">Start
                                Shopping</a>
                        </div>
                    </div>
                </div>
                <!-- /empty-->

            </div>
        </div>
    </div>
    </div>

    <footer>
        <?php include "footer.php"; ?>
    </footer>

    <script src="bootstrap.bundle.js"></script>
    <script src="script.js"></script>
</body>

</html>
