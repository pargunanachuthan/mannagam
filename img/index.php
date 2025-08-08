<?php include('include/header.php'); ?>

    <title>Mannagam Foundation | India</title>
    <meta name="description" content="Mannagam Foundation is a volunteer-run non profitable organization dedicated towards holistic learning, farmer's welfare and skill development for youth.">
    
    <?php include('include/css-links.php'); ?>
    <link rel="stylesheet" href="css/smooth-transitions.css">
    
</head>

<body>
    <!--[if lte IE 9]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
        <![endif]-->

    <!-- header-start -->
    <?php include('include/navbar.php'); ?>
    <!-- header-end -->

    <!-- slider_area_start -->
    <div class="slider_area" style="border-top:solid 1px #c3c3c3">
        <!-- <div class="single_slider  d-flex align-items-center slider_bg_1">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9">
                        <div class="slider_text ">
                            <span>MANNAGAM FOUNDATION</span>
                            <h3>Support our foundation</h3>
                            <p>This world is filling up love, keep supporting and spread love to who help needed.</p>
                            <a href="about-us-new.php" class="boxed-btn3">Learn More
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->
        <div id="demo" class="carousel slide" data-ride="carousel" data-interval="3000">

            <!-- Indicators -->
            <ul class="carousel-indicators">
                <li data-target="#demo" data-slide-to="0" class="active"></li>
                <li data-target="#demo" data-slide-to="1"></li>
                <li data-target="#demo" data-slide-to="2"></li>
            </ul>

            <!-- The slideshow -->
            <div class="carousel-inner">
                <div class="carousel-item active">
                    <img src="./img/banner/slider_1.png" class="img-fluid" alt="banner" style="width: 100%; height: 500px; object-fit: cover;">
                </div>
                <div class="carousel-item">
                    <img src="./img/banner/slider_2.jpg" class="img-fluid" alt="banner" style="width: 100%; height: 500px; object-fit: cover;">
                </div>
                <div class="carousel-item">
                    <img src="./img/banner/slider_4.JPG" class="img-fluid" alt="banner" style="width: 100%; height: 500px; object-fit: cover;">
                </div>
            </div>

            <!-- Left and right controls -->
            <a class="carousel-control-prev" href="javascript:void(0);" onclick="$('#demo').carousel('prev'); return false;">
                <span class="carousel-control-prev-icon"></span>
            </a>
            <a class="carousel-control-next" href="javascript:void(0);" onclick="$('#demo').carousel('next'); return false;">
                <span class="carousel-control-next-icon"></span>
            </a>

        </div>
    </div>
    <!-- slider_area_end -->

    <!-- reson_area_start  -->
    <div class="reson_area section_padding">
        <div class="container">
            <div class="row">
                <!-- <div class="col-md-12">
                    <div class="section_title mb-55">
                        <h3><span>Mannagam Montessori House</span></h3>
                    </div>
                </div> -->
                <div class="col-md-7" style="text-align: justify;">
                    <h3 class="mb-3"><span>🌱 Vision</span></h3>
                    <p class="pb-3" style="font-weight: 500; font-size: 18px;">
                        Healthy Soil and Wealthy Lifestyle for the Next Generation
                    </p>
                    
                    <h4 class="mb-3"><span>🏡 About Mannagam Foundation</span></h4>
                    <p class="pb-1">
                        Mannagam Foundation is a volunteer-led, non-profit organization dedicated to sustainable farming and holistic learning.
                    </p>
                    <p class="pb-1">
                        We nurture a safe, inclusive space where children can:
                    </p>
                    <ul class="pb-2" style="padding-left: 20px;">
                        <li>– Discover their inner potential</li>
                        <li>– Develop essential life skills</li>
                        <li>– Learn through hands-on, real-world experiences</li>
                    </ul>
                    <p class="pb-1">
                        Our campus is built using traditional mud-house architecture, designed for natural climate adaptability and rooted in the principles of recycling and sustainability.
                    </p>
                    <p class="pb-1">
                        We also work closely with farmers to:
                    </p>
                    <ul class="pb-2" style="padding-left: 20px;">
                        <li>Explore sustainable, natural farming practices</li>
                        <li>Support value addition to their produce</li>
                        <li>Contribute to long-term income and resilience</li>
                    </ul>
                    <a href="about-us-new.php" class="btn btn-outline-primary mt-3">Learn More About Us</a>
                </div>
                <div class="col-md-5" style="overflow: hidden;">
                    <img src="img/about/home-top.jpg" class="img-fluid">
                </div>
            </div>
        </div>
    </div>
    <!-- reson_area_end  -->

    <!-- popular_causes_area_start  -->
    <div class="popular_causes_area latest_activites_area pt-120">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="text-center mb-55">
                        <h3>Our Initiatives</h3>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-3">
                    <div class="single_cause">
                        <div class="thumb" style="height: 200px; overflow: hidden;">
                            <img src="img/banner/slider_4.JPG" alt="Science Centre" style="width: 100%; height: 100%; object-fit: contain; background: #f8f9fa; border: 2px solid #DE7725;">
                        </div>
                        <div class="causes_content">
                            <div class="custom_progress_bar">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 100%; background-color: #DE7725;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                        
                                    </div>
                                  </div>
                            </div>
                            <a href="science-centre.php" style="text-decoration: none;"><h4>Science Centre</h4></a>
                            <p>
                                Mannagam houses a unique Science Centre — an after-school learning space where children engage in experiential learning rooted in Soil, Sky, and Self.
                            </p>
                            <a class="read_more" href="science-centre.php">Read More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="single_cause">
                        <div class="thumb" style="height: 200px; overflow: hidden;">
                            <img src="img/about/Retreats-01.JPG" alt="" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #DE7725;">
                        </div>
                        <div class="causes_content">
                            <div class="custom_progress_bar">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 100%; background-color: #DE7725;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                        
                                    </div>
                                  </div>
                            </div>
                            <a href="mannagam-retreats.php" style="text-decoration: none;"><h4>Mannagam Retreats</h4></a>
                            <p>
                               A space to slow down, breathe deep, and become aware of self. Weekend retreats designed for individuals of all ages to rest, reconnect, and return.
                            </p>
                            <a class="read_more" href="mannagam-retreats.php">Read More</a>
                        </div>
                    </div>
                </div>

                <div class="col-md-3">
                    <div class="single_cause">
                        <div class="thumb" style="height: 200px; overflow: hidden;">
                            <img src="img/about/Ethno-Herbal.JPG" alt="" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #DE7725;">
                        </div>
                        <div class="causes_content">
                            <div class="custom_progress_bar">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 100%; background-color: #DE7725;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                        
                                    </div>
                                  </div>
                            </div>
                            <a href="ethno-herbal-lab.php" style="text-decoration: none;"><h4>Ethno Herbal Lab</h4></a>
                            <p>
                                The Ethno Herbal Lab at Mannagam is a space dedicated to reviving traditional herbal knowledge and connecting it with everyday life.
                            </p>
                            <a class="read_more" href="ethno-herbal-lab.php">Read More</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-3">
                    <div class="single_cause">
                        <div class="thumb" style="height: 200px; overflow: hidden;">
                            <img src="img/about/Arts-Studio.jpeg" alt="Arts Studio" style="width: 100%; height: 100%; object-fit: cover; border: 2px solid #DE7725;">
                        </div>
                        <div class="causes_content">
                            <div class="custom_progress_bar">
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: 100%; background-color: #DE7725;" aria-valuenow="30" aria-valuemin="0" aria-valuemax="100">
                                        
                                    </div>
                                  </div>
                            </div>
                            <a href="arts-studio.php" style="text-decoration: none;"><h4>Arts Studio</h4></a>
                            <p>
                                Mannagam Arts Studio is where every child learns to create, listen, move, and belong through traditional visual arts, music, and dance.
                            </p>
                            <a class="read_more" href="arts-studio.php">Read More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- popular_causes_area_end  -->

    <!-- counter_area_start  -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end  -->
   

    <!-- footer_start  -->
   <?php include('include/footer.php'); ?>
    <!-- footer_end  -->
    
    <script src="js/smooth-transitions.js"></script>
    <script src="js/carousel-fix.js"></script>
</body>
</html>