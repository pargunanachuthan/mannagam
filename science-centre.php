<?php include('include/header.php'); ?>

    <title>Science Centre | Mannagam Foundation</title>
    <meta name="description" content="Mannagam Science Centre is an after-school learning space where children engage in experiential learning rooted in Soil, Sky, and Self.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .science-icon {
            font-size: 48px;
            color: #DE7725;
            margin-bottom: 20px;
        }
        .science-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            height: 100%;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .science-card h4 {
            color: #DE7725;
            margin-bottom: 20px;
        }
        .learning-themes {
            background: #fff;
            border-left: 4px solid #DE7725;
            padding: 15px;
            margin-top: 20px;
        }
        .learning-themes h5 {
            color: #DE7725;
            font-size: 18px;
            margin-bottom: 15px;
        }
        .learning-themes ul {
            padding-left: 20px;
        }
        .learning-themes li {
            margin-bottom: 8px;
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
                        <h3>Mannagam Science Centre</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- science_centre_intro_start -->
    <div class="section_padding">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="text-center">
                        <img src="img/about/Science-Centre-Image.jpeg" alt="Mannagam Science Centre" class="img-fluid rounded shadow" style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section_title text-center mb-55">
                        <h3><span>Experiential Learning Space</span></h3>
                        <p>Mannagam houses a unique Science Centre — an after-school learning space where children engage in experiential learning rooted in Soil, Sky, and Self.</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <!-- Soil Science -->
                <div class="col-md-4 mb-4">
                    <div class="science-card">
                        <div class="text-center">
                            <div class="science-icon">
                                <i class="fa fa-leaf"></i>
                            </div>
                            <h4>🌾 Soil Science</h4>
                        </div>
                        
                        <p>At Mannagam, we help children connect with the soil through hands-on experiences that nurture respect for nature, sustainable farming practices, and ecological awareness.</p>
                        
                        <div class="learning-themes">
                            <h5>Learning Themes:</h5>
                            <ul>
                                <li>Soil Types and Layers</li>
                                <li>Soil and Water Testing</li>
                                <li>Soil Erosion and Conservation</li>
                                <li>Importance of Microbes</li>
                                <li>Composting and Organic Matter</li>
                            </ul>
                        </div>
                    </div>
                </div>
                
                <!-- Self Science -->
                <div class="col-md-4 mb-4">
                    <div class="science-card">
                        <div class="text-center">
                            <div class="science-icon">
                                <i class="fa fa-heart"></i>
                            </div>
                            <h4>🧭 Self Science</h4>
                        </div>
                        
                        <p>We conduct regular Awareness Talks — guided sessions that empower learners to understand their thoughts, emotions, and behaviors. These sessions focus on building self-awareness and nurturing value-based education through reflection and mindful action.</p>
                        
                        <div class="learning-themes">
                            <h5>Learning Themes:</h5>
                            <ul>
                                <li>Awareness Talks – Exploring emotions, thoughts, and how to respond mindfully</li>
                                <li>Value-Based Education – Encouraging empathy and integrity in everyday actions</li>
                                <li>Non-Sectarian Yoga & Meditation – Tools for Inner Awareness</li>
                            </ul>
                            <p style="margin-top: 15px; font-size: 14px; color: #666;">As part of our Self Science curriculum, yoga and meditation are offered in a non-religious, inclusive way to foster focus and emotional balance.</p>
                        </div>
                    </div>
                </div>
                
                <!-- Space Science -->
                <div class="col-md-4 mb-4">
                    <div class="science-card">
                        <div class="text-center">
                            <div class="science-icon">
                                <i class="fa fa-star"></i>
                            </div>
                            <h4>🌌 Space Science</h4>
                        </div>
                        
                        <p>At Mannagam, we bring space science down to Earth for young learners through engaging activities, sky observations, and explorations of the wonders of the cosmos.</p>
                        
                        <div class="learning-themes">
                            <h5>Learning Themes:</h5>
                            <ul>
                                <li>Telescopes and Sky-Watching</li>
                                <li>Climate, Weather, and Seasons</li>
                                <li>Astronomy vs. Astrology</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- science_centre_intro_end -->

    <!-- counter_area_start -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->
</body>
</html>