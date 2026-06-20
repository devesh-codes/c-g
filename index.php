<!DOCTYPE html>
<html lang="en">
    <!--<< Header Area >>-->
    <head>
       <!-- ========== Meta Tags ========== -->
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="author" content="wowtheme7">
        <meta name="description" content="C & G Survey Technical Services">
        <!-- ======== Page title ============ -->
   <?php include"top-links.php" ?>
                            
    </head>
    <body>

        <!-- Preloader -->
        <!-- <div class="preloader">
            <div class="spinner-wrap">
                <div class="preloader-logo">
                    <img src="assets/img/preloader.svg" alt="" class="img-fluid">
                </div>
                <div class="spinner"></div>
            </div>
        </div> -->

         <!-- Back To Top Start -->
        <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button>

        <!-- MouseCursor Start -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>

        <!-- Offcanvas Area Start -->
        <div class="fix-area">
            <div class="offcanvas__info">
                <div class="offcanvas__wrapper">
                    <div class="offcanvas__content">
                        <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">
                            <div class="offcanvas__logo">
                                <a href="#index.html">
                                    <img width="150" src="assets/img/logo/logo2.png" alt="logo-img">
                                </a>
                            </div>
                            <div class="offcanvas__close">
                                <button>
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        </div>
                        <h3 class="offcanvas-title">Hello There!</h3>
                        <p>C & G Survey Technical Services is a leading survey service provider based in Delhi, specializing in advanced surveying technologies and geospatial solutions. Founded by Mr. Gunjan Choudhary, the company has successfully executed numerous projects involving land surveying, mapping, infrastructure development, and geospatial data collection. </p>
                        <div class="mobile-menu fix mt-15"></div>
                        

                        <div class="offcanvas__contact">
                            <h3>Contact Us</h3>
                            <ul class="contact-list">
                                <li>
                                    <div class="icon">
                                       <i class="far fa-phone-alt"></i>
                                    </div>
                                    <div class="content">
                                        <p>Call Us</p>
                                        <h4><a href="#tel:+919319714106 ">+91 93197 14106</a></h4>
                                    </div>
                                </li>
                                
                                <li>
                                    <div class="icon">
                                       <i class="fal fa-map-marker-alt"></i>
                                    </div>
                                    <div class="content">
                                        <p>Location</p>
                                        <h4>
                                            New Delhi, India
                                        </h4>
                                    </div>
                                </li>
                            </ul>
                        </div>
                        <a href="#" class="theme-btn-main style-2">
                            <span class="theme-btn-arrow-left"> <i class="fa-solid fa-arrow-up-right"></i> </span>
                            <span class="theme-btn">Download Brochure</span>
                            <span class="theme-btn-arrow-right"> <i class="fa-solid fa-arrow-up-right"></i> </span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="offcanvas__overlay"></div>

        <!-- Header Section Start -->
       <?php include"header.php" ?>
        
        <!-- Search Start -->
        <div class="search-popup">
            <div class="search-popup__overlay search-toggler"></div>
            <div class="search-popup__content">
                <form role="search" method="get" class="search-popup__form" action="#">
                    <input type="text" id="search" name="search" placeholder="Search Here...">
                    <button type="submit" aria-label="search submit" class="search-btn">
                        <span><i class="fa-regular fa-magnifying-glass"></i></span>
                    </button>
                </form>
            </div>
        </div>

        <div id="smooth-wrapper">
            <div id="smooth-content">

            <!-- Hero-section Start -->
           <?php include"home_hero.php" ?>

            <!-- Marquee Section Start -->
            <?php include"marquee.php" ?>

            <!-- About-section Start -->
           <?php include"home_abt.php" ?>

            <!-- Service-section Start -->
            <?php include"home_service.php" ?>

            <!-- Feature-section Start -->
           <?php include"home_feature.php" ?>

             <!-- Project-section Start -->

            <!-- Brand Section Start -->
            

             <!-- Counter-section Start -->

           

           

            <!-- Project-section Start -->
           

            <!-- Counter-section Start -->
            <?php include"counter.php" ?>

            <!-- Team-section Start -->
            <?php include"home_gallery.php" ?>
            <!-- Testimonial-section Start -->
           <?php include"home_testimonial.php" ?>

            <!-- Marque-section Start -->
           <?php include"marquee.php" ?>

            <!-- News-section Start -->
           <?php include"home_blogs.php" ?>
           
            

         

            <!-- Social-List-section Start -->
           <?php include"home_social.php" ?>

            <!-- Footer-section Start -->
           <?php include"footer.php" ?>

            </div>
         </div>

         
       
<a href="#assets/brochure/C&G-Survey-Brochure.pdf" class="sticky-brochure" download>
    <i class="fas fa-download"></i>
    <span>Download Brochure</span>
</a>
    </body>
</html>