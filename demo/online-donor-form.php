<?php include('include/header.php'); ?>

    <title>Online Donor Form | Mannagam Foundation</title>
    <meta name="description" content="">
    
    <?php include('include/css-links.php'); ?>
    
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->


    <!-- header-start -->
    <?php include('include/navbar.php'); ?>
    <!-- header-end -->

    <!-- bradcam_area_start  -->
    <div class="bradcam_area breadcam_bg overlay d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>Online Donor Form</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

    <!-- reson_area_start  -->
    <div class="reson_area pt-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <!-- <p><strong>How to donate:</strong></p> -->
                </div>
                <div class="col-md-7 pt-3">
                    <!-- form card register -->
                    <div class="card card-outline-secondary">
                        <div class="card-header">
                            <h3 class="mb-0">Fill your details</h3>
                        </div>
                        <div class="card-body">
                            <form autocomplete="off" name="Volunteers" method="POST" action="./msend/online-donor-form-process.php" class="form" role="form">
                                <div class="form-group">
                                    <label for="name">Full Name</label> 
                                    <input name="name" class="form-control" id="name" placeholder="Full name" type="text" required="">
                                </div>
                                <div class="form-group">
                                    <label for="contact">Contact Number</label> 
                                    <input name="contact" class="form-control" id="contact" placeholder="Contact Number" required="" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="postal_address">Postal Address:</label> 
                                    <textarea name="postal_address" class="form-control" id="postal_address" placeholder="Postal Address" required=""></textarea>
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label> 
                                    <input name="email" class="form-control" id="email" placeholder="Email" required="" type="email">
                                </div>
                                <div class="form-group">
                                    <label for="contact">PAN Number (if you would like to claim 80G exemption):</label> 
                                    <input name="pan_number" class="form-control" id="contact" placeholder="PAN Number" required="" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="amount">Amount (please specify currency)</label> 
                                    <input name="amount" class="form-control" id="amount" placeholder="Amount" required="" type="text">
                                </div>
                                <div class="form-group">
                                    <button name="submit" class="btn btn-danger btn-md btn-block" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <div class="col-md-12">
                        <p class="pt-3">
                            <strong>Note:</strong> All the above fields are mandatory , excluding pan
                        </p>
                        <p class="pt-3">
                            Once customer fills and submit, then the bank details and phone number can be displayed to make payment
                        </p>
                    </div>
                    <!-- /form card register -->
                </div>
                <div class="offset-1 col-md-4" style="overflow: hidden;">
                    <img src="img/help/3.png" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <!-- reson_area_end  -->

    <!-- counter_area_start  -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end  -->

    <!-- footer_start  -->
    <?php include('include/footer.php') ?>
    <!-- footer_end  -->

    
</body>
</html>