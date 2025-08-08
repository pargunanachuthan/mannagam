<header>
    <div class="header-area">
        <div id="sticky-header" class="main-header-area" style="background-image: url('img/banner/wooden-bg.JPG') !important; background-size: cover !important; background-position: center !important; background-repeat: no-repeat !important;">
            <div class="container-fluid">
                <div class="row align-items-center" style="padding: 0; margin: 0; min-height: auto;">
                    <div class="col-xl-3 col-lg-3 d-flex align-items-center">
                        <div class="logo d-flex align-items-center">
                            <div class="d-flex align-items-center" style="height: auto; padding: 0; margin: 0;">
                                <a href="index.php" style="text-decoration: none;">
                                    <img src="img/logo.png" alt="Mannagam Logo" style="height: 110px; margin-right: 5px; display: block;">
                                </a>
                                <a href="index.php" class="text-white" style="font-size: 50px; font-family: Verdana; font-weight: bold; text-decoration: none; display: block; padding: 0; margin: 0; line-height: 1; height: auto; color: white !important;">
                                    MANNAGAM
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-xl-9 col-lg-9">
                        <div class="main-menu d-flex justify-content-end align-items-center" style="width: 100%;">
                            <nav style="width: 100%;">
                                <ul id="navigation" class="d-flex align-items-center justify-content-end" style="margin-left: auto; width: auto;">
                                    <li><a href="index.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Home</a></li>
                                    <li><a href="about-us-new.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">About Us</a></li>
                                    <li><a href="what-we-do.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Our Initiatives <i class="ti-angle-down"></i></a>
                                        <ul class="submenu">
                                            <li><a href="science-centre.php">Science Centre</a></li>
                                            <li><a href="farmers-hub-new.php">Farmers Hub</a></li>
                                            <li><a href="ethno-herbal-lab.php">Ethno Herbal Lab</a></li>
                                            <li><a href="arts-studio.php">Arts Studio</a></li>
                                            <li><a href="food-festival.php">Traditional Food Festival</a></li>
                                        </ul>
                                    </li>
                                    <li class="hide-mobile"><a href="volunteer.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Join Us <i class="ti-angle-down"></i></a>
                                        <ul class="submenu hide-mobile">
                                            <li><a href="volunteer.php">Volunteers</a></li>
                                            <li><a href="donation.php">Donation</a></li>
                                        </ul>
                                    </li>
                                    <li class="d-block d-sm-none"><a href="volunteer.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Volunteer with us</a></li>
                                    <li class="d-block d-sm-none"><a href="donation.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Donate</a></li>
                                    <li><a href="mannagam-retreats.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Mannagam Retreats</a></li>
                                    <li><a href="online-music-class.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Music Class</a></li>
                                    <li><a href="blog.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Blog</a></li>
                                    <li><a href="contact-us.php" style="color: #D50809; -webkit-text-stroke: 1px white; text-stroke: 1px white;">Contact</a></li>
                                    <li>
                                        <div class="Appointment">
                                            <div class="book_btn d-none d-lg-block">
                                                <a href="donation.php" style="background-color: #C58527; color: white; border: 2px solid white; font-weight: bold;">Donate Now</a>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </nav>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="mobile_menu d-block d-lg-none"></div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Contact info and social media moved below navbar -->
        <div class="header-contact-bar" style="padding: 2px 0; margin: 0;">
            <div class="container-fluid px-0">
                <div class="row no-gutters" style="margin: 0; padding: 0;">
                    <div class="col-xl-6 col-md-6 col-lg-6" style="padding: 0;">
                        <div class="short_contact_list" style="padding: 0; margin: 0; line-height: 1; font-size: 12px;">
                            <ul style="margin: 0; padding: 0;">
                                <li><a href="#"> <i class="fa fa-phone"></i> +91 74188 81884</a></li>
                                <li><a href="#"> <i class="fa fa-envelope"></i> info@mannagamfoundation.org</a></li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-xl-6 col-md-6 col-lg-6" style="padding: 0;">
                        <div class="social_media_links text-right" style="padding: 0; margin: 0; line-height: 1; font-size: 12px;">
                            <a href="https://www.facebook.com/mannagamfoundationorganisation"><i class="fa fa-facebook"></i></a>
                            <a href="https://www.instagram.com/mannagamfoundation/"><i class="fa fa-instagram"></i></a>
                            <a href="https://www.youtube.com/@MannagamFoundation"><i class="fa fa-youtube"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<script>
// Make navbar fixed and always visible
document.addEventListener("DOMContentLoaded", function() {
    if (window.jQuery) {
        // Remove any existing scroll handlers that might interfere
        $(window).off('scroll.navbar');
        
        // Force the navbar to be fixed
        $(".header-area").css({
            "position": "fixed",
            "top": "0",
            "left": "0",
            "right": "0",
            "width": "100%",
            "z-index": "9999",
            "padding": "0"
        });
        
        // Ensure main header area styling
        $(".main-header-area").css({
            "position": "relative",
            "background-image": "url('img/banner/wooden-bg.JPG')",
            "background-size": "cover",
            "background-position": "center",
            "background-repeat": "no-repeat",
            "border-radius": "0",
            "margin": "0",
            "transform": "none",
            "transition": "none"
        }).addClass("sticky");
        
        // Add proper body padding
        var headerHeight = $(".header-area").outerHeight();
        $("body").css("padding-top", (headerHeight + 20) + "px");
        
        // Prevent any scroll-based changes
        $(window).on('scroll.navbar', function() {
            $(".main-header-area").addClass("sticky");
        });
    }
});
</script>