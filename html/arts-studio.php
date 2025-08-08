<?php include('include/header.php'); ?>

    <title>Arts Studio | Mannagam Foundation</title>
    <meta name="description" content="Mannagam Arts Studio - Crafting Culture. Creating Joy. Traditional visual arts, music, and dance classes for children.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .arts-icon {
            font-size: 48px;
            color: #DE7725;
            margin-bottom: 20px;
        }
        .arts-card {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            height: 100%;
            border-left: 4px solid #DE7725;
        }
        .arts-card h4 {
            color: #2c3e50;
            margin-bottom: 20px;
        }
        .offering-section {
            margin-top: 40px;
        }
        .offering-item {
            margin-bottom: 30px;
        }
        .offering-item h5 {
            color: #DE7725;
            font-size: 20px;
            margin-bottom: 15px;
        }
        .offering-item ul {
            padding-left: 20px;
        }
        .offering-item li {
            margin-bottom: 10px;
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
                        <h3>Mannagam Arts Studio</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- arts_studio_intro_start -->
    <div class="section_padding">
        <div class="container">
            <div class="row justify-content-center mb-5">
                <div class="col-lg-8">
                    <div class="text-center">
                        <img src="img/about/Arts-Studio.jpeg" alt="Mannagam Arts Studio" class="img-fluid rounded shadow" style="max-height: 400px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="section_title text-center mb-55">
                        <h3><span>Crafting Culture. Creating Joy.</span></h3>
                        <p>At Mannagam, the arts are more than hobbies — they're pathways to self-discovery and shared heritage. The Arts Studio is where every child learns to create, listen, move, and belong.</p>
                    </div>
                </div>
            </div>
            
            <div class="row offering-section">
                <div class="col-lg-12">
                    <h3 class="mb-4">Our Offerings</h3>
                </div>
                
                <!-- Visual Arts -->
                <div class="col-md-4 offering-item">
                    <div class="arts-card">
                        <div class="text-center">
                            <div class="arts-icon">
                                <i class="fa fa-paint-brush"></i>
                            </div>
                            <h4>🎨 Traditional Visual Arts</h4>
                        </div>
                        
                        <ul>
                            <li><strong>Natural Color Painting</strong> – Creating eco-friendly colors from herbs and minerals</li>
                            <li><strong>Pottery</strong> – Sculpting clay into meaningful forms</li>
                            <li><strong>Palm Crafts</strong> – Traditional weaving of palm leaves into beautiful and usable crafts</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Music -->
                <div class="col-md-4 offering-item">
                    <div class="arts-card">
                        <div class="text-center">
                            <div class="arts-icon">
                                <i class="fa fa-music"></i>
                            </div>
                            <h4>🎵 Music – Our Heartbeat</h4>
                        </div>
                        
                        <p>Our structured music classes are led by experienced mentors who guide children in both classical and folk traditions.</p>
                        <p>Classes are offered in both offline and online formats, making them accessible for children near and far.</p>
                        
                        <ul>
                            <li><strong>Instruments:</strong> Keyboard, Flute, Veena, Parai</li>
                            <li><strong>Vocal:</strong> Foundation in voice training with cultural depth</li>
                            <li><strong>Music Theory:</strong> Learning the science and structure behind sound and melody</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Dance -->
                <div class="col-md-4 offering-item">
                    <div class="arts-card">
                        <div class="text-center">
                            <div class="arts-icon">
                                <i class="fa fa-child"></i>
                            </div>
                            <h4>💃 Dance – Expression Through Movement</h4>
                        </div>
                        
                        <p>As an extension of our music sessions, children explore dance as a fun, expressive outlet — mostly through folk and western forms.</p>
                        <p>No pressure, just pure joy and rhythm in motion!</p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-lg-12 text-center">
                    <div class="section_title">
                        <h3><span>Join Us</span></h3>
                        <p class="mt-4">Come be a part of the Mannagam Arts Studio!</p>
                        <p>Call or email us to join our group or one-on-one sessions — available both online and offline.</p>
                        
                        <div class="mt-5">
                            <a href="contact-us.php" class="boxed-btn3" style="background-color: #DE7725; color: white;">Contact Us</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- arts_studio_intro_end -->

    <!-- counter_area_start -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->
</body>
</html>