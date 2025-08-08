<?php include('include/header.php'); ?>

    <title>Online Music Classes | Mannagam Foundation</title>
    <meta name="description" content="Join our weekend online music classes conducted via Google Meet. Learn music in a fun and interactive environment every weekend from 11 AM to 2 PM.">
    
    <?php include('include/css-links.php'); ?>
    
    <style>
        .class-details {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
        }
        .class-details h3 {
            margin-bottom: 20px;
            color: #DE7725;
        }
        .class-info {
            margin-bottom: 15px;
        }
        .class-info i {
            color: #DE7725;
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }
        .join-button {
            background: #DE7725;
            color: white;
            padding: 15px 30px;
            border-radius: 5px;
            display: inline-block;
            margin-top: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: all 0.3s ease;
        }
        .join-button:hover {
            background: #DE7725;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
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
                        <h3>Online Music Classes</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- bradcam_area_end -->

    <!-- class_details_start -->
    <div class="section_padding">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto">
                    <div class="class-details">
                        <h3 class="text-center">Weekend Music Sessions</h3>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="class-info">
                                    <i class="fa fa-calendar"></i> <strong>Days:</strong> Every Weekend
                                </div>
                                <div class="class-info">
                                    <i class="fa fa-clock-o"></i> <strong>Time:</strong> 11:00 AM - 2:00 PM
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="class-info">
                                    <i class="fa fa-video-camera"></i> <strong>Platform:</strong> Google Meet
                                </div>
                                <div class="class-info">
                                    <i class="fa fa-users"></i> <strong>Open for:</strong> All Ages
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-4">
                            <p>Our structured music classes are led by experienced mentors who guide children in both classical and folk traditions.</p>
                            
                            <p>Classes are offered in both offline and online formats, making them accessible for children near and far.</p>
                            
                            <p><strong>Instruments:</strong> Keyboard, Flute, Veena, Parai<br>
                            <strong>Vocal:</strong> Foundation in voice training with cultural depth<br>
                            <strong>Music Theory:</strong> Learning the science and structure behind sound and melody</p>
                            
                            <a href="https://meet.google.com/yyy-nbno-fjt" target="_blank" class="join-button">
                                <i class="fa fa-video-camera mr-2"></i> Join Class Now
                            </a>
                        </div>
                    </div>
                    
                    <div class="mt-5">
                        <h4>What to Expect</h4>
                        <p>Join our interactive online music sessions and explore the joy of learning music from home. Our experienced instructors will guide you through a fun and engaging musical journey.</p>
                        
                        <p>Our music classes are designed to provide a comprehensive musical education in a fun and engaging environment. Whether you're a beginner or have some musical experience, our classes will help you develop your skills and appreciation for music.</p>
                        
                        <h4 class="mt-4">How to Join</h4>
                        <ol>
                            <li>Click on the "Join Class Now" button above at the scheduled time</li>
                            <li>Allow Google Meet to access your camera and microphone</li>
                            <li>Enter your name and join the session</li>
                            <li>Enjoy learning music with our expert instructors!</li>
                        </ol>
                        
                        <div class="alert alert-info mt-4">
                            <i class="fa fa-info-circle mr-2"></i> Please join a few minutes early to ensure your audio and video are working properly.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- class_details_end -->

    <!-- footer_start -->
    <?php include('include/footer.php'); ?>
    <!-- footer_end -->

</body>
</html>