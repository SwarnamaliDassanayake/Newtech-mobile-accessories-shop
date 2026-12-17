<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\receipt.png" />
    <title>| New Tech</title>


    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rl="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

</head>

<body class="background2">

    <?php include "header.php"; ?>


    <div class="text-center">
        <span class="text4 fs-1 text-success">Invoice</span>
    </div>
    <hr />

    <div class="container-fluid">
        <div class="row">




            <div class="col-12 border border-primary rounded mb-3 col-md-10 offset-md-1 bg-body-secondary">
                <div class="row m-2">

                    <div class="col-12 btn-toolbar btn-group-sm justify-content-end mt-1 mb-2">
                        <button class="btn btn-dark me-2"><i class="bi bi-printer-fill"></i> print</button>
                        <button class="btn btn-danger me-2"><i class="bi bi-filetype-pdf"></i> Export as PDF</button>
                    </div>

                    <hr />


                    <div class="col-12">
                        <div class="row">

                            <div class="col-6">
                                <div class="row">
                                    <div class="col-12">
                                        <img src="resources\ntlogo.png" class="rounded float-start"
                                            style="height:60px; width:100px;">
                                    </div>
                                    <div class="col-12 fw-bold text-start mb-2">
                                        <span> Kings' Street, Matale, Sri Lanka</span><br />
                                        <span>+9466 1234567</span><br />
                                        <span>newtech@gmail.com</span>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border border-1 border-danger" />

                            <div class="col-12 mb-4">
                                <div class="row">
                                    <div class="col-6">
                                        <h4 class="text-start text2">INVOICE TO :</h4>
                                        <h5>Client Name</h5>
                                        <span>Address</span><br />
                                        <span>Mobile</span><br />
                                        <span>client@gmail.com</span>
                                    </div>
                                    <div class="col-6 text-end mt-4">
                                        <h1 class="text-primary text2">Your Invoice</h1>
                                        <span class="fw-bold">Date & Time : </span><br />
                                        <span>08-01-2023 12:30:34</span>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12">
                                <table class="table">

                                    <thead>
                                        <tr class="border border-1 border-danger bg-black text-white">
                                            <th class="text-center">#</th>
                                            <th class="text-center">Product</th>
                                            <th class="text-end">Unit Price</th>
                                            <th class="text-end">Quantity</th>
                                            <th class="text-end">Price</th>
                                        </tr>
                                    </thead>

                                    <tbody class="border-danger">
                                        <tr>
                                            <td class="bg-info text-black fs-6">01</td>

                                            <td class="bg-secondary">
                                                <div class="card-body ms-0 m-0 text-center">
                                                    <h5 class="card-title fs-5 fw-bold text-light">Rii Mini Keyboard
                                                    </h5>
                                                    <span class="text-warning">Description : </span>
                                                    <span class="text-warning">2.0 USB port</span>
                                                    <span class="text-warning">Black Colour</span>
                                                    <span class="text-warning">Support to PC & Tv</span>
                                                </div>
                                            </td>

                                            <td class="fw-bold fs-6 text-end pt-4 bg-info text-black">Rs. 55,078 .00
                                            </td>
                                            <td class="fw-bold fs-6 text-end pt-4 bg-secondary">01</td>
                                            <td class="fw-bold fs-6 text-end pt-4 bg-info text-black">Rs. 55,078 .00
                                            </td>
                                        </tr>
                                    </tbody>

                                    <tfoot class="border-danger">
                                        <tr>
                                            <td colspan="3" class="border-0 "></td>
                                            <td class="fs-5 text-end fw-bold">SUBTOTAL</td>
                                            <td class="text-end ">Rs. 55,078 .00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fs-5 text-end fw-bold border-warning">Delivery Fee</td>
                                            <td class="text-end border-warning">Rs. 500 .00</td>
                                        </tr>
                                        <tr>
                                            <td colspan="3" class="border-0"></td>
                                            <td class="fs-5 text-end fw-bold border-warning text-warning ">GRAND TOTAL
                                            </td>
                                            <td class="text-end border-warning text-danger">Rs. 55,578 .00</td>
                                        </tr>
                                    </tfoot>


                                </table>
                            </div>

                            <div class="col-4 text-center" style="margin-top: -100px;">
                                <span class="fs-1 fw-bold text-danger">Thank You !</span>
                            </div>

                            <div
                                class="col-12 border-start border-4 border-danger mt-3 mb-3 bg-black text-white rounded">
                                <div class="row">
                                    <div class="col-12 mt-3 mb-3">
                                        <label class="form-label fw-bold fs-5 text2">NOTICE : </label><br />
                                        <label class="form-label fs-6">Deliver within 7 days.Purchased items can return
                                            before 7 days of
                                            Delivery.</label>
                                    </div>
                                </div>
                            </div>

                            <hr class="border border-1 border-warning" />

                            <div class="col-12 text-center mb-3">
                                <label class="form-label fs-5 text-black fw-bold">
                                    Invoice was created on a computer and is valid without the Signature and Seal.
                                </label>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include "footer.php"; ?>

        <script src="bootstrap.bundle.js"></script>
        
</body>

</html>
