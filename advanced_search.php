<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\advanced-search.png" />
    <title>| New Tech</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/new tech2.png" />
</head>

<body class="background2">

    <header>
        <?php include "header.php"; ?>
    </header>


    <div class="container-fluid">
        <div class="row">

            <!--logo & topic-->
            <div class="col-12">
                <div class="row justify-content-center mt-md-3 mx-4 offset-md-1">
                    <img src="resources\ntlogo.png" class="col-12 col-md-2 rounded float-start mx-1 mx-lg-4"
                        style="height:90px; width:160px;">
                    <div class="mt-md-3 text-center text-md-start col-12 col-md-6 offset-md-2 offset-lg-1">
                        <p class="fs-1 text3 advancedSearch">Advanced Search</p>
                    </div>
                </div>
            </div>
            <!--logo & topic-->

            <hr />

            <!--search-->
            <div class="offset-md-2 col-12 col-md-8 bg-dark rounded mb-2">
                <div class="row">

                    <div class="offset-md-1 col-12 col-md-10">
                        <div class="row">
                            <div class="col-12 col-md-10 mt-2 mb-1">
                                <input type="text" class="form-control" placeholder="Type Keyword to Search..."
                                    id="t" />
                            </div>
                            <div class="col-12 col-md-2 mt-2 mb-1 d-grid">
                                <button type="button" class="btn btn-outline-warning">Search</button>
                            </div>
                            <div class="col-12">
                                <hr class="border border-3 border-primary" />
                            </div>
                        </div>
                    </div>

                    <div class="offset-md-1 col-12 col-md-10">
                        <div class="row">

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12 col-md-4 mb-2">
                                        <select class="form-select" id="Category">
                                            <option value="0">Select Category</option>
                                            <option value="0">Cell Phones, Smart Watches & Accessories</option>
                                            <option value="0"> Video Games & Consoles</option>
                                            <option value="0">TV, & Audio Electronics</option>
                                            <option value="0">Home Electronics</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-4 mb-2">
                                        <select class="form-select" id="Brand">
                                            <option value="0">Select Brand</option>
                                            <option value="0">Huawei</option>
                                            <option value="0">Samsung</option>
                                            <option value="0">Lenovo</option>
                                            <option value="0">Softlogic</option>
                                            <option value="0">LG</option>
                                            <option value="0">Nokia</option>
                                            <option value="0">Apple</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-4 mb-2">
                                        <select class="form-select" id="Model">
                                            <option value="0">Select Model</option>
                                            <option value="0">y7a</option>
                                            <option value="0">y5 lite</option>
                                            <option value="0">z-one</option>
                                            <option value="0">J1-ACE</option>
                                            <option value="0">Nova 2i</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6 mb-2">
                                        <select class="form-select" id="Condition">
                                            <option value="0">Select Condition</option>
                                            <option value="0">Brandnew</option>
                                            <option value="0">Used</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6 mb-2">
                                        <select class="form-select" id="Colour">
                                            <option value="0">Select Colour</option>
                                            <option value="0">Black</option>
                                            <option value="0">Blue</option>
                                            <option value="0">Pink</option>
                                        </select>
                                    </div>

                                    <div class="col-12 col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Price From..."
                                            id="pricefrom" />
                                    </div>

                                    <div class="col-12 col-md-6 mb-2">
                                        <input type="text" class="form-control" placeholder="Price To..."
                                            id="priceto" />
                                    </div>

                                </div>
                            </div>

                        </div>
                    </div>

                </div>
            </div>
            <!--/search-->

            <!--sortby-->
            <div class="offset-md-2 col-12 col-md-8 bg-dark rounded mb-2">
                <div class="row">
                    <div class="offset-4 offset-md-8 col-8 col-md-4 mt-2 mb-2">
                        <select
                            class="form-select border border-start-0 border-top-0 border-end-0 border-2 border-warning shadow-none"
                            id="s">
                            <option value="0">SORT BY</option>
                            <option value="1">PRICE HIGH TO LOW</option>
                            <option value="2">PRICE LOW TO HIGH</option>
                            <option value="3">QUANTITY HIGH TO LOW</option>
                            <option value="4">QUANTITY LOW TO HIGH</option>
                        </select>
                    </div>
                </div>
            </div>
            <!--/sortby-->

            <!--result box-->
            <div class="offset-md-2 col-12 col-md-8 bg-dark rounded mb-2">
                <div class="row mt-2">
                    <div class="offset-md-1 col-12 col-md-10 text-center">
                        <div class="row" id="view_area">
                        <div class="col-12 mx-auto mt-2">
                            <img src="resources\icons\search.png" class="rounded mx-auto d-block mt-2" style="height: 13; width: 15rem;">
                        </div>
                            <div class="offset-3 col-6 mt-3 mb-5">
                                <label class="form-label fs-2 fw-bold text2 text-light">No Items Searched Yet.</label>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--/result box-->

        </div>
    </div>

    <footer>
        <?php include "footer.php"; ?>
    </footer>

    <script src="bootstrap.bundle.js"></script>
   
</body>

</html>
