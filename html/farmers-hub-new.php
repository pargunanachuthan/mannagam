<?php include('include/header.php'); ?>

    <title>Farmers Hub | Mannagam Foundation</title>
    <meta name="description" content="The Mannagam Farmers Hub is a platform dedicated to supporting farmers in their journey from chemical-based agriculture to natural and regenerative farming practices.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .initiative-list {
            margin-bottom: 30px;
        }
        .initiative-list li {
            margin-bottom: 10px;
            position: relative;
            padding-left: 25px;
        }
        .initiative-list li:before {
            content: "•";
            color: #DE7725;
            font-size: 20px;
            position: absolute;
            left: 0;
            top: -2px;
        }
        .section-divider {
            height: 2px;
            background: #f0f0f0;
            margin: 40px 0;
        }
        .highlight-box {
            background: #f8f9fa;
            border-left: 4px solid #DE7725;
            padding: 20px;
            margin-bottom: 30px;
        }
    </style>
</head>

<body>
    <!-- header-start -->
    <?php include('include/navbar.php'); ?>
    <!-- header-end -->

    <!-- bradcam_area_start  -->
    <div class="bradcam_area breadcam_bg overlay d-flex align-items-center justify-content-center" style="height: 200px;">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>Farmers Hub</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end  -->

    <!-- farmers_hub_start  -->
    <div class="reson_area pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <h3 class="mb-4"><span>🌾 Mannagam Farmers Hub</span></h3>
                    <p>
                        The Mannagam Farmers Hub is a platform dedicated to supporting farmers in their journey from chemical-based agriculture to natural and regenerative farming practices.
                    </p>
                    
                    <h4 class="mt-4 mb-3">We work closely with farmers to:</h4>
                    <ul class="initiative-list">
                        <li>Encourage the use of natural fertilizers and traditional techniques</li>
                        <li>Explore value addition and create pathways for farmer-owned branding</li>
                        <li>Build a farmer-led supply chain that connects directly with consumers</li>
                        <li>Facilitate awareness, training, and access to sustainable agricultural resources</li>
                    </ul>
                </div>
                <div class="col-md-5">
                    <img src="img/farmers_hub.JPG" class="img-fluid rounded">
                </div>
            </div>
        </div>
    </div>
    <!-- farmers_hub_end  -->

    <!-- initiatives_start  -->
    <div class="reson_area latest_activites_area pt-5 pb-5" style="background-color: #f8f9fa;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-5">
                    <img src="img/about/Farmer Centre_2.jpg" class="img-fluid rounded">
                </div>
                <div class="col-md-7">
                    <h3 class="mb-4"><span>Our On-ground Initiatives</span></h3>
                    <ul class="initiative-list">
                        <li>Conducting free training on honey bee keeping to promote biodiversity and income diversification</li>
                        <li>Carrying out free afforestation drives in partnership with the Tamil Nadu Government Social Forestry Department</li>
                        <li>Distributing free seeds and fertilizers, and providing technical inputs through Krishi Vigyan Kendra (Farm Science Centre, Government of India)</li>
                        <li>Offering free soil and water testing services in collaboration with the Tamil Nadu Agricultural Department</li>
                        <li>Creating awareness about government schemes beneficial to farmers through the Tamil Nadu Agricultural Department</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <!-- initiatives_end  -->

    <!-- food_festival_start  -->
    <div class="reson_area pt-5 pb-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-7">
                    <h3 class="mb-4"><span>🥣 Mannagam Traditional Food Festival</span></h3>
                    <p>
                        As part of our public outreach, we host the Mannagam Traditional Food Festival — an annual gathering that brings together over 5,000 people, including farmers, consumers, and community members.
                    </p>
                    <p>
                        This vibrant celebration of traditional food and farming culture fosters meaningful connections between producers and the public, supporting the collective shift toward chemical-free, community-rooted agriculture.
                    </p>
                    
                    <div class="highlight-box mt-4">
                        <h5>Join us at our next festival!</h5>
                        <p class="mb-3">Experience traditional foods, meet local farmers, and learn about sustainable agricultural practices that benefit both people and the planet.</p>
                        <p class="mb-1"><strong>📞 Phone:</strong> +91 74188 81884</p>
                        <p class="mb-0"><strong>✉️ Email:</strong> info@mannagamfoundation.org</p>
                    </div>
                </div>
                <div class="col-md-5">
                    <img src="img/about/food-festival.jpg" class="img-fluid rounded" onerror="this.src='img/about/Farmer Centre_1.jpg'">
                </div>
            </div>
        </div>
    </div>
    <!-- food_festival_end  -->

    <!-- counter_area_start  -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end  -->

    <!-- footer_start  -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end  -->
</body>
</html>