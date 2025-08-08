<?php include('include/header.php'); ?>

    <title>Volunteer | Mannagam Foundation</title>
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
                        <h3>Volunteers</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

    <!-- reson_area_start  -->
    <div class="reson_area section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-12">
                    <p>Welcome to the path of finding ourself in the service of others.</p>
                </div>
                <div class="col-md-7">
                    <!-- form card register -->
                    <div class="card card-outline-secondary">
                        <div class="card-header">
                            <h3 class="mb-0">Fill your details</h3>
                        </div>
                        <div class="card-body">
                            <form autocomplete="off" name="Volunteers" method="POST" action="./msend/volunteer-process.php" class="form" role="form">
                                <div class="form-group">
                                    <label for="name">Name</label> 
                                    <input name="name" class="form-control" id="name" placeholder="Full name" type="text" required="">
                                </div>
                                <div class="form-group">
                                    <label for="email">Email</label> 
                                    <input name="email" class="form-control" id="email" placeholder="Email" required="" type="email">
                                </div>
                                <div class="form-group">
                                    <label for="contact">Contact</label> 
                                    <input name="contact" class="form-control" id="contact" placeholder="Contact number" required="" type="number">
                                </div>
                                <div class="form-group">
                                    <label for="nationaity">Nationality</label> 
                                    <input name="nationaity" class="form-control" id="nationaity" placeholder="Nationality" required="" type="text">
                                </div>
                                <div class="form-group">
                                    <label for="interest">Area of interest</label> 
                                    <select class="form-control" id="v" name="interest">
                                        <option value="">Select</option>
                                        <option value="Teaching">Teaching</option>
                                        <option value="Food Processing">Food Processing</option>
                                        <option value="Physical Education">Physical Education</option>
                                        <option value="Skill Development">Skill Development</option>
                                        <option value="Natural Farming">Natural Farming</option>
                                        <option value="Composting and Waste Management">Composting and Waste Management</option>
                                        <option value="Research and Documentation of herbs">Research and Documentation of herbs</option>
                                        <option value="Others">Others</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="message">Query</label> 
                                    <textarea name="message" class="form-control" id="message" placeholder="Type your message" required=""></textarea>
                                </div>
                                <div class="form-group">
                                    <button name="submit" class="btn btn-danger btn-md btn-block" type="submit">Submit</button>
                                </div>
                            </form>
                        </div>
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