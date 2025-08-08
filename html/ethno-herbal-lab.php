<?php include('include/header.php'); ?>

    <title>Ethno Herbal Lab | Mannagam Foundation</title>
    <meta name="description" content="The Ethno Herbal Lab at Mannagam is a space dedicated to reviving traditional herbal knowledge and connecting it with everyday life.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .herbal-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            height: 100%;
            border-left: 4px solid #5DB85C;
            position: relative;
            overflow: hidden;
        }
        .herbal-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-size: cover;
            background-position: center;
            opacity: 0.4;
            z-index: 1;
        }
        .herbal-card > * {
            position: relative;
            z-index: 2;
            color: black;
        }
        .herbal-card h4 {
            color: black !important;
        }
        .herbal-card p {
            color: black !important;
        }
        .herbal-card:nth-child(1)::before {
            background-image: url('https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=400');
        }
        .herbal-card:nth-child(2)::before {
            background-image: url('https://images.unsplash.com/photo-1503454537195-1dcabb73ffb9?w=400');
        }
        .herbal-card:nth-child(3)::before {
            background-image: url('https://images.unsplash.com/photo-1559757148-5c350d0d3c56?w=400');
        }
        .herbal-card:nth-child(4)::before {
            background-image: url('https://images.unsplash.com/photo-1416879595882-3373a0480b5b?w=400');
        }
        .herbal-card h4 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .herbal-icon {
            font-size: 48px;
            color: #5DB85C;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <!-- header-start -->
    <?php include('include/navbar.php'); ?>
    <!-- header-end -->

    <!-- bradcam_area_start -->
    <div class="bradcam_area breadcam_bg overlay d-flex align-items-center justify-content-center" style="height: 200px;">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>Ethno Herbal Lab</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- herbal_lab_intro_start -->
    <div class="section_padding">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="text-center">
                        <img src="img/about/Ethno-Herbal.JPG" alt="Ethno Herbal Lab" class="img-fluid rounded shadow" style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section_title text-center mb-55">
                        <h3><span>🌿 Ethno Herbal Lab</span></h3>
                        <p>The Ethno Herbal Lab at Mannagam is a space dedicated to reviving traditional herbal knowledge and connecting it with everyday life.</p>
                        <p>We focus on the identification of herbs and the documentation of their practical uses — from food to wellness — rooted in indigenous wisdom.</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Herbal Food Making -->
                <div class="col-md-6 mb-4">
                    <div class="herbal-card">
                        <div class="text-center">
                            <div class="herbal-icon">
                                <i class="fa fa-utensils"></i>
                            </div>
                            <h4>Herbal Food Making</h4>
                        </div>
                        <p>Exploring how local herbs can be used in everyday cooking for better health</p>
                    </div>
                </div>
                
                <!-- Educational Sessions -->
                <div class="col-md-6 mb-4">
                    <div class="herbal-card">
                        <div class="text-center">
                            <div class="herbal-icon">
                                <i class="fa fa-child"></i>
                            </div>
                            <h4>Educational Sessions for Children</h4>
                        </div>
                        <p>Helping young learners discover the power of herbs and natural healing</p>
                    </div>
                </div>
                
                <!-- Community Training -->
                <div class="col-md-6 mb-4">
                    <div class="herbal-card">
                        <div class="text-center">
                            <div class="herbal-icon">
                                <i class="fa fa-users"></i>
                            </div>
                            <h4>Community Training Programs</h4>
                        </div>
                        <p>Offering hands-on guidance to the general public on the usage of herbs in daily life</p>
                    </div>
                </div>
                
                <!-- Herbal Cultivation -->
                <div class="col-md-6 mb-4">
                    <div class="herbal-card">
                        <div class="text-center">
                            <div class="herbal-icon">
                                <i class="fa fa-seedling"></i>
                            </div>
                            <h4>Promoting Herbal Cultivation</h4>
                        </div>
                        <p>Supporting farmers to grow herbs and explore value addition, contributing to diversified income sources</p>
                    </div>
                </div>
            </div>
            
            <div class="row justify-content-center mt-5">
                <div class="col-lg-10">
                    <div class="section_title text-center">
                        <p>The Ethno Herbal Lab blends ancient knowledge with modern relevance, making traditional practices accessible, educational, and economically empowering.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- herbal_lab_intro_end -->

    <!-- counter_area_start -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->
</body>
</html>