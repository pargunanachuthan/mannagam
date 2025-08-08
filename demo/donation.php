<?php include('include/header.php'); ?>

    <title>Donation | Mannagam Foundation</title>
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
                        <h3>Donation</h3>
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
                    <p><strong>How to donate:</strong></p>
                    <i><strong>INDIAN FUNDS</strong></i>
                    <p class="pt-2">
                        <ul class="unordered-list">
                            <li>Donations received in India as Rupees are exempt from Tax as per sec 80 G.</li>
                            <li>Please fill this <strong><a href="online-donor-form.php">online donor form</a></strong> for compliance and receipts.</li>
                            <li>Funds can be  transferred  to the following “Mannagam Foundation” account:</li>
                            <li>Account Details:
                                <ul class="unordered-list">
                                    <li><strong>Account no:</strong> 50200075991880</li>
                                    <li><strong>Bank:</strong> HDFC Bank</li>
                                    <li><strong>Branch:</strong> Uthangarai</li>
                                    <li><strong>IFSC code:</strong> HDFC0005850</li>
                                    <li><strong>Address:</strong> Krishnagiri District, Tamil Nadu</li>
                                </ul>
                            </li>
                            <li>Gpay, PhonePay, PayTM - Mobile Number: 7418881884</li>
                        </ul>
                    </p>
                    <p class="pt-3">
                        Receipts will be sent to the email id mentioned in the online donor form
                    </p>

                    <p class="pt-3"><strong>FOREIGN  FUNDS</strong></p>

                    <p>
                        If you wish to donate from abroad in foreign currency , please mail us to <strong>info@mannagamfoundation.org</strong> with the below details and we will initiate the process as per compliance.
                    </p>
                </div>
                <div class="col-md-7 pt-3">
                    <!-- form card register -->
                    <div class="card card-outline-secondary">
                        <div class="card-header">
                            <h3 class="mb-0">Fill your details</h3>
                        </div>
                        <div class="card-body">
                            <form autocomplete="off" name="Volunteers" method="POST" action="./msend/donation-process.php" class="form" role="form">
                                <div class="form-group">
                                    <label for="name">Full Name</label> 
                                    <input name="name" class="form-control" id="name" placeholder="Full name" type="text" required="">
                                </div>
                                <div class="form-group">
                                    <label for="mobile">Contact Number</label> 
                                    <input name="mobile" class="form-control" id="mobile" placeholder="Contact Number" required="" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="country">Country</label> 
                                    <input name="country" class="form-control" id="country" placeholder="Country" required="" type="text">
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