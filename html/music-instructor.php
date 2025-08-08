<?php include('include/header.php'); ?>

    <title>Music Instructor | Mannagam Foundation</title>
    <meta name="description" content="Meet our experienced music instructor who conducts weekend online music classes. Learn about their background, expertise, and teaching philosophy.">
    
    <?php include('include/css-links.php'); ?>
    
</head>

<body>
    <!-- header-start -->
    <?php include('include/navbar.php'); ?>
    <!-- header-end -->

    <!-- bradcam_area_start -->
    <div class="bradcam_area breadcam_bg overlay d-flex align-items-center justify-content-center">
        <div class="container">
            <div class="row">
                <div class="col-xl-12">
                    <div class="bradcam_text text-center">
                        <h3>Our Music Instructor</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- instructor_details_start -->
    <div class="instructor_details section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <div class="instructor_image text-center">
                        <img src="img/instructor/music-instructor.webp" alt="Music Instructor" class="img-fluid rounded" style="max-width: 100%; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <div class="social_links mt-4">
                            <a href="#" class="mr-2"><i class="fa fa-facebook-square fa-2x" style="color: #3b5998;"></i></a>
                            <a href="#" class="mr-2"><i class="fa fa-twitter-square fa-2x" style="color: #1da1f2;"></i></a>
                            <a href="#" class="mr-2"><i class="fa fa-linkedin-square fa-2x" style="color: #0077b5;"></i></a>
                            <a href="#"><i class="fa fa-youtube-square fa-2x" style="color: #ff0000;"></i></a>
                        </div>
                    </div>
                </div>
                
                <div class="col-lg-8">
                    <div class="instructor_info">
                        <h2 class="mb-3">Priya Sharma</h2>
                        <p class="designation mb-4" style="color: #ff6b35; font-style: italic;">Senior Music Instructor</p>
                        
                        <div class="instructor_bio mb-5">
                            <h4 class="mb-3">About the Instructor</h4>
                            <p>
                                Priya Sharma is a passionate music educator with over 15 years of experience teaching both vocal and instrumental music. She holds a Master's degree in Music from Delhi University and has trained under renowned classical musicians in both Carnatic and Hindustani traditions.
                            </p>
                            <p>
                                Her teaching philosophy centers around making music accessible to everyone while maintaining a strong foundation in classical techniques. Priya believes that music is not just about learning notes and rhythms but about expressing emotions and connecting with our cultural heritage.
                            </p>
                        </div>
                        
                        <div class="expertise mb-5">
                            <h4 class="mb-3">Areas of Expertise</h4>
                            <div class="row">
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Carnatic Vocal Music</li>
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Hindustani Classical</li>
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Piano</li>
                                    </ul>
                                </div>
                                <div class="col-md-6">
                                    <ul class="list-unstyled">
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Keyboard</li>
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Music Theory</li>
                                        <li class="mb-2"><i class="fa fa-check-circle text-success mr-2"></i> Composition</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                        
                        <div class="teaching_approach mb-5">
                            <h4 class="mb-3">Teaching Approach</h4>
                            <p>
                                Priya's classes are structured to accommodate students of all skill levels. Beginners start with the fundamentals of music theory, ear training, and basic techniques, while more advanced students work on complex compositions and performance skills.
                            </p>
                            <p>
                                Her interactive teaching style ensures that each student receives personalized attention and feedback, even in a group setting. Through a combination of demonstrations, practice exercises, and constructive criticism, she helps students develop their musical abilities at their own pace.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="row mt-5">
                <div class="col-12">
                    <h4 class="mb-4">Instruments & Equipment</h4>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="instrument_card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="img/instruments/piano.webp" alt="Piano" class="img-fluid rounded mb-3">
                        <h5>Piano</h5>
                        <p>
                            Our instructor uses a professional-grade digital piano for demonstrations during online classes. Students are encouraged to have access to a keyboard or piano for practice, though it's not mandatory for beginners.
                        </p>
                    </div>
                </div>
                <div class="col-md-6 mb-4">
                    <div class="instrument_card" style="background: white; padding: 20px; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                        <img src="img/instruments/keyboard.png" alt="Keyboard" class="img-fluid rounded mb-3">
                        <h5>Electronic Keyboard</h5>
                        <p>
                            For beginners, an electronic keyboard is a great starting instrument. Our instructor can guide students on selecting an appropriate keyboard based on their budget and learning goals.
                        </p>
                    </div>
                </div>
            </div>
            
            <div class="row mt-4">
                <div class="col-12 text-center">
                    <a href="music-classes.php" class="btn btn-primary" style="background: linear-gradient(45deg, #ff6b35, #f7931e); border: none; padding: 12px 30px;">
                        <i class="fa fa-arrow-left mr-2"></i>Back to Music Classes
                    </a>
                </div>
            </div>
        </div>
    </div>
    <!-- instructor_details_end -->

    <!-- counter_area_start -->
    <?php include('include/counter-area.php'); ?>
    <!-- counter_area_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->

</body>
</html>