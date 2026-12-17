<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" href="resources\icons\newtech.png" />
    <title>| Updte Products</title>

    <link rel="stylesheet" href="bootstrap.css" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" />
    <link rel="stylesheet" href="style.css" />

    <link rel="icon" href="resource/new tech2.png" />

</head>

<body class="background3 ">
    <?php include "header2.php"; ?>


    <div class="container-fluid">
        <div class="row gy-3">

            <div class="col-12">
                <div class="row">

                    <div class="col-12 text-center">
                        <h2 class="h2 text-success text3 fs-1">Update My Products</h2>
                    </div>

                    <br />

                    <div class="col-12">
                        <div class="row">

                            <div class="col-12 col-md-4 border-end border-danger">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-info fs-5">Select Product
                                            Category</label>
                                    </div>
                                    <div class="col-12">
                                        <select class="form-select text-center fs-6">
                                            <option value="0">Select Category</option>
                                            <option value="0">Cell Phones, Smart Watches & Accessories</option>
                                            <option value="0"> Video Games & Consoles</option>
                                            <option value="0">TV, & Audio Electronics</option>
                                            <option value="0">Home Electronics</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="col-12 col-md-4 border-end border-danger text-info mt-2 mt-md-0">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold fs-5">Select Product
                                            Brand</label>
                                    </div>
                                    <div class="col-12">
                                        <select class="form-select text-center fs-6">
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
                                </div>
                            </div>

                            <div class="col-12 col-md-4 border-end border-danger text-info mt-1 mt-md-0">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold fs-5">Select Product
                                            Model</label>
                                    </div>
                                    <div class="col-12">
                                        <select class="form-select text-center fs-6">
                                            <option value="0">Select Model</option>
                                            <option value="0">y7a</option>
                                            <option value="0">y5 lite</option>
                                            <option value="0">z-one</option>
                                            <option value="0">J1-ACE</option>
                                            <option value="0">Nova 2i</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr class=" col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-info fs-5">
                                            Add a Title to your Product
                                        </label>
                                    </div>
                                    <div class="offset-0 offset-md-2 col-12 col-md-8 mb-2">
                                        <input type="text" class="form-control fs-6" />
                                    </div>
                                </div>
                            </div>

                            <hr class=" col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-12 col-md-4 border-end border-danger">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold text-info fs-5">Select
                                                    Product Condition</label>
                                            </div>

                                            <div class="col-12 text-light">
                                                <div class="form-check form-check-inline mx-5 col-md-3">
                                                    <input class="form-check-input" type="radio" id="brandnew"
                                                        name="condition" />
                                                    <label class="form-check-label fw-bold"
                                                        for="brandnew">Brandnew</label>
                                                </div>
                                                <div class="form-check form-check-inline col-md-3">
                                                    <input class="form-check-input" type="radio" id="used"
                                                        name="condition" checked />
                                                    <label class="form-check-label fw-bold" for="used">Used</label>
                                                </div>
                                            </div>

                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4 border-end border-danger mt-2 mt-md-0">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold text-info fs-5">Select
                                                    Product Colour</label>
                                            </div>
                                            <div class="col-12">
                                                <select class="form-select text-center">
                                                    <option>Select Colour</option>
                                                    <option>red</option>
                                                    <option>blue</option>
                                                    <option>black</option>
                                                    <option>Pink</option>
                                                </select>
                                            </div>

                                            <div class="col-12 mt-2">
                                                <label for="exampleColorInput"
                                                    class="form-label input-group-text fs-6">Add Your Owned
                                                    Colour&nbsp;&nbsp;
                                                    <input type="color"
                                                        class="form-control form-control-color offset-5 offset-md-0 offset-lg-2"
                                                        style="width: 7rem;" id="exampleColorInput" value="#563d7c"
                                                        title="Choose your color">
                                                </label>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-12 col-md-4">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold text-info fs-5 mt-1 mt-md-0">Add
                                                    Product
                                                    Quantity</label>
                                            </div>
                                            <div class="col-12">
                                                <input type="number" class="form-control" min="0" />
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                            <hr class=" col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">

                                    <div class="col-6 border-end border-danger">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold fs-5 text-info">Cost Per
                                                    Item</label>
                                            </div>
                                            <div class="offset-0 offset-md-2 col-12 col-md-8">
                                                <div class="input-group mb-2 mt-2">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="text" class="form-control fs-6" />
                                                    <span class="input-group-text">.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="col-6 mb-1">
                                        <div class="row">
                                            <div class="col-12">
                                                <label class="form-label fw-bold fs-5 text-info">Approved
                                                    Payment Methods</label>
                                            </div>
                                            <div class="col-12 text-light">
                                                <div class="form-check form-check-inline mx-3 col-md-3">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                                <label class="form-check-label" for="inlineCheckbox1">Card
                                                        Payment</label>
                                                </div>
                                                <div class="form-check form-check-inline mx-3 mx-md-0">
                                                <input class="form-check-input" type="checkbox" id="inlineCheckbox1" value="option1">
                                                <label class="form-check-label" for="inlineCheckbox1">Cash On
                                                        Delivary</label>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-info fs-5">Delivery Cost</label>
                                    </div>
                                    <div class="col-12 col-md-6 border-end border-danger">
                                        <div class="row">
                                            <div class="col-12 offset-md-1 col-md-3">
                                                <label class="form-label text-light">Delivery Cost Within Kandy</label>
                                            </div>
                                            <div class="col-12 col-md-8">
                                                <div class="input-group mb-2 mt-2">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="text" id="dwk" class="form-control" />
                                                    <span class="input-group-text fs-6">.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-12 col-md-6">
                                        <div class="row">
                                            <div class="col-12 offset-md-1 col-md-3">
                                                <label class="form-label fs-6 text-light">Delivery Cost Out Of
                                                    Kandy</label>
                                            </div>
                                            <div class="col-12 col-md-8">
                                                <div class="input-group mb-2 mt-2">
                                                    <span class="input-group-text">Rs.</span>
                                                    <input type="text" id="dok" class="form-control" />
                                                    <span class="input-group-text">.00</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold text-info fs-5">Product
                                            Description</label>
                                    </div>
                                    <div class="col-12">
                                        <textarea cols="20" rows="15" class="form-control"
                                            id="description fs-6"></textarea>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border-danger" />

                            <div class="col-12">
                                <div class="row">
                                    <div class="col-12">
                                        <label class="form-label fw-bold fs-5 text-info">Add Product
                                            Images</label>
                                    </div>
                                    <div class="col-12 col-md-6 offset-md-3 ">

                                        <div class="row">
                                            <div class="col-4 border border-warning rounded">
                                                <img src=" resources\icons\box.png" class="img-fluid"
                                                    style="width: 200px;" id="image" />
                                            </div>
                                            <div class="col-4 border border-warning rounded">
                                                <img src="resources\icons\box.png" class="img-fluid"
                                                    style="width: 200px;" id="image2" />
                                            </div>
                                            <div class="col-4 border border-warning  rounded">
                                                <img src="resources\icons\box.png" class="img-fluid"
                                                    style="width: 200px;" id="image3" />
                                            </div>
                                        </div>
                                    </div>
                                    <div class="offset-md-3 col-12 col-md-6 d-grid mt-3 mb-3">
                                        <input type="file" class="d-none" id="imageuploader" multiple />
                                        <label for="imageuploader" class="col-12 btn btn-warning">Upload Images</label>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border-success" />

                            <div class="offset-md-4 col-12 col-md-4 d-grid mt-2 mb-3">
                                <button type="submit" class="btn btn-success" data-bs-toggle="modal"
                                    data-bs-target="#exampleModal">Update Product</button>
                            </div>

                            <div class="modal fade offset-5" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel"
                                aria-hidden="true" style="max-width:300px;">
                                <div class="modal-dialog">
                                    <div class="modal-content bg-dark">
                                        <div class="text-start p-2">
                                            <h1 class="modal-title fs-3 text-primary text2 mx-2" id="exampleModalLabel">
                                                Update Success.</h1>
                                        </div>
                                        <div class="offset-10">
                                                        <button type="button" class="btn btn-outline-success p-1 mb-3 btn-sm"
                                                            data-bs-dismiss="modal">Ok</button>
                                                    </div>
                                    </div>
                                </div>
                            </div>

                            <hr class="col-12 border-success" />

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
