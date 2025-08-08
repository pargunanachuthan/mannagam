<?php include('include/header.php'); ?>

    <title>Traditional Food Festival | Mannagam Foundation</title>
    <meta name="description" content="The Mannagam Traditional Food Festival is an annual gathering that brings together over 5,000 people, including farmers, consumers, and community members.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .festival-highlight {
            background: #f8f9fa;
            border-left: 4px solid #DE7725;
            padding: 20px;
            margin-bottom: 30px;
        }
        .festival-stats {
            background: #DE7725;
            color: white;
            padding: 30px;
            border-radius: 10px;
            margin: 30px 0;
        }
        .stat-number {
            font-size: 48px;
            font-weight: bold;
            display: block;
            margin-bottom: 10px;
        }
        .stat-label {
            font-size: 18px;
        }
        .gallery-img {
            margin-bottom: 20px;
            border-radius: 5px;
            overflow: hidden;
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
                        <h3>Traditional Food Festival</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- festival_intro_start -->
    <div class="section_padding">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section_title text-center mb-55">
                        <h3><span>🥣 Mannagam Traditional Food Festival</span></h3>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-7">
                    <div class="festival-highlight">
                        <p class="mb-0">
                            As part of our public outreach, we host the Mannagam Traditional Food Festival — an annual gathering that brings together over 5,000 people, including farmers, consumers, and community members.
                        </p>
                    </div>
                    
                    <p>
                        This vibrant celebration of traditional food and farming culture fosters meaningful connections between producers and the public, supporting the collective shift toward chemical-free, community-rooted agriculture.
                    </p>
                    
                    <h4 class="mt-4 mb-3">Festival Highlights:</h4>
                    <ul class="mb-4">
                        <li>Traditional food demonstrations and tastings</li>
                        <li>Direct farmer-to-consumer marketplace</li>
                        <li>Cultural performances celebrating agricultural heritage</li>
                        <li>Educational workshops on sustainable farming practices</li>
                        <li>Community seed exchange program</li>
                    </ul>
                </div>
                
                <div class="col-md-5">
                    <img src="img/food_festival.png" class="img-fluid rounded" onerror="this.src='img/about/Farmer Centre_1.jpg'">
                </div>
            </div>
            
            <div class="row festival-stats text-center mt-5">
                <div class="col-md-4">
                    <span class="stat-number">5,000+</span>
                    <span class="stat-label">Annual Visitors</span>
                </div>
                <div class="col-md-4">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Local Farmers</span>
                </div>
                <div class="col-md-4">
                    <span class="stat-number">100+</span>
                    <span class="stat-label">Traditional Recipes</span>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12">
                    <h3 class="mb-4"><span>Join Us at Our Next Festival</span></h3>
                    <p>
                        The Mannagam Traditional Food Festival is more than just an event—it's a movement toward reconnecting with our food heritage and supporting sustainable agricultural practices. By bringing together farmers, consumers, and community members, we create a space for meaningful exchange and collective action.
                    </p>
                    <p>
                        Stay tuned for announcements about our next festival date. Follow us on social media or sign up for our newsletter to be the first to know!
                    </p>
                    
                    <div class="text-center mt-5">
                        <a href="contact-us.php" class="btn btn-primary btn-lg">Contact Us for More Information</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- festival_intro_end -->

    <!-- counter_area_start -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->
</body>
</html>