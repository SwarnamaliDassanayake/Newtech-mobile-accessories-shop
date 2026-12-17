<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\buy.png" />
    <title>| New Tech</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rl="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />


</head>

<body class="background2">

    <?php include "header.php"; ?>

    <hr />

    <div class="col-12 border border-primary rounded mb-3 col-md-10 offset-md-1 bg-body-secondary">
        <div class="row m-2">
            <div class="col-12 col-md-10 border border-primary rounded bg-black offset-md-1">
                <a class="text-info text3 text-center nav-link fs-4" href="home.php">New Tech</a>
            </div>
            <img src="resources\products\rii mini keyboard.jpg" class="card-img-top img-thumbnail mt-2 rounded mx-auto d-block"
                style="height: 300px; width: 300px;" />
            <div class="col-12 col-lg-11">
                <div class="card-body mt-1">
                    <h5 class="card-title fs-2 fw-bold text-info">Rii Mini Keyboard</h5>
                    <hr>
                    <span class="fs-5 fw-bold text-black">
                    Rii Mini Keyboard for gaming - with 2.0 USB port - Black Colour - Support to PC & Tv
                    </span>
                    <hr/>
                    <span>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-fill text-warning"></i>
                        <i class="bi bi-star-half text-warning"></i>
                        <i class="bi bi-star text-warning"></i>
                        &nbsp;&nbsp;
                        <a class="fs-5 text-primary nav-link">18 Product Ratings</a>
                    </span>
                    <hr/>
                    <div>
                        <span class="fs-5 fw-bold text-success">2 Years Warranty</span><br />
                        <span class="fs-5 fw-bold text-black-50">Condition : Brandnew</span><br />
                        <span class="fs-5 fw-bold text-black-50">Quantity : </span>&nbsp;&nbsp;
                        <input type="number" min="0" class="col-2">
                    </div>
                    <hr/>

                    <span class="fs-5 fw-bold text-black-50">Price : </span>&nbsp;&nbsp;
                    <span class="fs-5 fw-bold text-black">Rs. 55,078.00</span><br />
                    <hr/>

                </div>
            </div>
            <div class="col-12 col-md-9 offset-md-2">
                <a href="invoice.php" class="btn btn-success mt-2 mt-md-0 mb-2 col-12 col-md-3 text-black"
                    onclick="window.location='invoice.php'">Buy Now &nbsp; <i class="bi bi-cash-coin"></i></a>
                <a href="watchlist.php" class="btn btn-danger mb-2 col-12 col-md-3 text-black">Add to Watchlist
                    &nbsp; <i class="bi bi-suit-heart"></i></a>
                <a href="cart.php" class="btn btn-warning mb-2 col-12 col-md-3 text-black">Add To Cart &nbsp; <i
                        class="bi bi-cart3"></i></a>
            </div>
        </div>
    </div>
  
<hr/>

    <?php include "footer.php"; ?>


    <script src="bootstrap.bundle.js"></script>
   
</body>

</html>
