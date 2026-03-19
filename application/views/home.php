<?php 
// echo "<pre>"; print_r($experiences_home); die;
    //error_reporting(0);
 ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title>Terratales - Tour Packages</title>

<?php include("includes_tour/css.php");?>  

</head>
<body>
 <!-- preloader -->
        <div class="loader-wrap">
            <div class="preloader">
                <div class="preloader-close">Preloader Close</div>
                <div id="handle-preloader" class="handle-preloader">
                    <div class="animation-preloader">
                        <div class="spinner"></div>
                        <div class="txt-loading">
                            <span data-text-preloader="t" class="letters-loading">
                                t
                            </span>
                            <span data-text-preloader="e" class="letters-loading">
                                e
                            </span>
                            <span data-text-preloader="r" class="letters-loading">
                                r
                            </span>
                            <span data-text-preloader="r" class="letters-loading">
                                r
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                a
                            </span>
                            <span data-text-preloader="t" class="letters-loading">
                                t
                            </span>
                            <span data-text-preloader="a" class="letters-loading">
                                a
                            </span>
                            <span data-text-preloader="l" class="letters-loading">
                                l
                            </span>
                            <span data-text-preloader="e" class="letters-loading">
                                e
                            </span>
                            <span data-text-preloader="s" class="letters-loading">
                                s
                            </span>
                        </div>
                    </div>  
                </div>
            </div>
        </div>
        <!-- preloader end -->
    <div class="boxed_wrapper">

       <?php include("includes_tour/header.php");?>       

        <!-- banner-section -->
        <section class="banner-section" style="background-image: url(<?php echo base_url(); ?>uploads/sliders/<?php echo $banner_home[0]['HeaderImage']; ?>);">
            <div class="pattern-layer" style="background-image: url(<?php echo base_url(); ?>uploads/sliders/<?php echo $banner_home[0]['Image']; ?>);"></div>
            <div class="auto-container">
                <div class="content-box">
                    <h2><?php echo $banner_home[0]['Heading']; ?></h2>
                    <p><?php echo $banner_home[0]['SmallDesc']; ?></p>
					
                </div>
            </div>
        </section>
        <!-- banner-section end -->

        <!-- about-style-three -->
        <section class="about-style-three bg-color-1">
            <div class="pattern-layer" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-4.png);"></div>
            <div class="anim-icon">
                <div class="icon anim-icon-1" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-2.png);"></div>
                <div class="icon anim-icon-2" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
                <div class="icon anim-icon-3" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
            </div>
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-6 col-sm-12 content-column">
                        <div class="content_block_3">
                            <div class="content-box text-right">
                                <div class="image-box">
                                    <figure class="image"><img src="<?php echo base_url(); ?>assets/tours/images/resource/about.jpg" alt=""></figure>
                                </div>
                                <div class="text">
                                    <p>We take pride in transforming each itinerary into an experience to remember and memories to cherish. Our travel and tour packages aptly maintain the fares at competent rates and other charges like consultation, planning, luxury hotel reservation services and tour designing charges etc. are very nominal so as to extend affordability to our customers. We are committed to provide quality and excellence to our customers.</p>
                                                                     
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 content-column">
                        <div class="content_block_4">
                            <div class="content-box">
                                <div class="text">
                                    <h1>About Terratales</h1>
                                    <p>We delve into the soul of India, and let our clients experience a truly unique and authentic flavor of this mesmerizing part of the world.</p>
                                </div>

                                <!-- offer-section -->
                                <section class="offer-section home-5 sec-pad">
                                    <div class="auto-container">
                                        <div class="single-item-carousel owl-carousel owl-theme owl-nav-none">
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                            <div class="offer-block-one">
                                                <div class="inner-box">
                                                    <figure class="image-box"><img src="<?php echo base_url(); ?>uploads/menu/<?php echo $about_home[0]['header_image']; ?>" alt=""></figure>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </section>
                                <!-- offer-section end -->

                                <!--<figure class="image-box"><img src="<?php //echo base_url(); ?>uploads/menu/<?php //echo $about_home[0]['header_image']; ?>" alt=""></figure>-->
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- about-style-three end -->

        <!-- place-style-three -->
        <section class="place-style-three sec-pad">
            <div class="anim-icon">
                <div class="icon anim-icon-1" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
                <div class="icon anim-icon-2" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
            </div>
            <div class="auto-container">
                <div class="sec-title centred">
                    <p>Choose Your place</p>
                    <h2>Selected Experiences</h2>
                </div>
                <div class="row clearfix">
                    <div class="four-item-carousel owl-carousel owl-theme owl-nav-none dots-style-one">
                <?php
				
				if(count($experiences_home) > 0) 
				 { 
				foreach($experiences_home as $key => $experiences_home_row) 
				  { ?>
					   <div class="place-block-two">
                            <div class="inner-box">
							<a href="<?php echo base_url(); ?>experiences/<?php echo $experiences_home_row['url']; ?>">
                                <figure class="image-box">
									<img src="<?php echo base_url(); ?>uploads/tour/<?php echo $experiences_home_row['homepageimage']; ?>" alt="">
								</figure>
                                <div class="text">
                                    <h3><?php  echo $experiences_home_row['expname']; ?></h3>
                                </div>
								</a>
                            </div>
                        </div>
				  <?php } } ?>						
					<!--	
                        <div class="place-block-two">
                            <div class="inner-box">
                                <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place1.jpg" alt=""></figure>
                                <div class="text">
                                    <h3>Roopkund Trek, Uttarakhand</h3>
                                </div>
                            </div>
                        </div>                       
						-->                  						
                    </div>				
					
                </div>
            </div>
        </section>
        <!-- place-style-three end -->
       
        <!-- tour-style-two -->
        <section class="tour-style-two">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <h2>Selected Programs</h2>
                </div>
                <div class="row clearfix">
				<?php 
				
				if(count($popular_itinerary) > 0) 
				 { 
				foreach($popular_itinerary as $key => $itinerary_row) 
				  {
					foreach($itinerary_row['child'] as $key => $loc_row) 
				     {
					  if($loc_row['locationsName'] == 'Inbound' || $loc_row['locationsName'] == 'Domestic') 
					   {						
				?>
                    <div class="col-lg-6 col-md-12 col-sm-12 tour-block">
                        <div class="tour-block-two wow fadeInLeft animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box">
                            <!--        <img src="<?php echo base_url(); ?>assets/tours/images/tour/tour.jpg" alt="">  -->
							<img src="<?php echo base_url(); ?>uploads/tourimage/<?php echo $itinerary_row['homeimage_short']; ?>" alt="">
                                    <a href="#"><i class="fas fa-link"></i></a>
                                </figure>
                                <div class="content-box">
                                <!--    <div class="rating"><span><i class="fas fa-star"></i>8.0 Superb</span></div> -->
                                    <h3><a href="#"><?php echo $itinerary_row['TourName']; ?></a></h3>
                                    <!--<h4>$170.00<span> / Per person</span></h4>-->
                                    <p><?php echo substr($itinerary_row['TourDescription'],0,80); ?>..</p>
                                    <div class="btn-box">
                                        <a href="<?php echo base_url(); ?>india/detail/<?php echo strtolower($loc_row['location_url']); ?>/<?php echo strtolower($itinerary_row['tour_slug']); ?>" class="theme-btn">See Details</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
					
					<?php } } } } ?>
									
                </div>
            </div>
        </section>
        <!-- tour-style-two end -->

		 <!-- feature-section -->
        <section class="feature-section centred sec-pad bg-color-1">
            <div class="auto-container">
                <div class="sec-title text-center">
                    <p>Terratales Specials</p>
                    <h2>Why Terratales?</h2>
                </div>
                <div class="row clearfix">
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/feature-1.jpg" alt=""></figure>
                                <div class="lower-content">
                                    <div class="icon-box"><i class="icon-1"></i></div>
                                    <h4>2000+ Our Worldwide Guides</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated animated" data-wow-delay="200ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/feature-2.jpg" alt=""></figure>
                                <div class="lower-content">
                                    <div class="icon-box"><i class="icon-2"></i></div>
                                    <h4>100% Trusted Tour Agency</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated animated" data-wow-delay="400ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/feature-3.jpg" alt=""></figure>
                                <div class="lower-content">
                                    <div class="icon-box"><i class="icon-3"></i></div>
                                    <h4>12+ Years of Travel Experience</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 col-sm-12 feature-block">
                        <div class="feature-block-one wow fadeInUp animated animated" data-wow-delay="600ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/feature-4.jpg" alt=""></figure>
                                <div class="lower-content">
                                    <div class="icon-box"><i class="icon-4"></i></div>
                                    <h4>98% of Our Travelers are Happy</h4>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- feature-section end -->
	
        <!-- testimonial-section -->
     <!--   <section class="testimonial-section sec-pad centred bg-color-1">
            <div class="auto-container">
                <div class="sec-title centred">
                    <p>Review & Testimonials</p>
                    <h2>Top Reviews for Terratales</h2>
                </div>
                <div class="three-item-carousel owl-carousel owl-theme owl-nav-none">
                    <div class="testimonial-block-one">
                        <div class="inner-box">
                            <ul class="rating-box clearfix">
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                            </ul>
                            <div class="text">
                                <div class="icon" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/icons/quote-1.png);"></div>
                                <p>Lorem ipsum dolor amet consectet adipiscing sed do eiusmod tempor incididunt labore et dolore magna aliqua ipsum suspen disse ultrices gravida Risus</p>
                            </div>
                            <div class="author-box">
                                <h4>Mike Hardson</h4>
                                <span class="designation">Traveler</span>
                                <figure class="thumb-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/testimonial-1.png" alt=""></figure>
                            </div>
                        </div>
                    </div>
                    <div class="testimonial-block-one">
                        <div class="inner-box">
                            <ul class="rating-box clearfix">
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                                <li><i class="icon-Star"></i></li>
                            </ul>
                            <div class="text">
                                <div class="icon" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/icons/quote-1.png);"></div>
                                <p>Lorem ipsum dolor amet consectet adipiscing sed do eiusmod tempor incididunt labore et dolore magna aliqua ipsum suspen disse ultrices gravida Risus</p>
                            </div>
                            <div class="author-box">
                                <h4>Amy Johnson</h4>
                                <span class="designation">Traveler</span>
                                <figure class="thumb-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/testimonial-2.png" alt=""></figure>
                            </div>
                        </div>
                    </div>
            
                </div>
				
            </div>
        </section> -->
        <!-- testimonial-section end -->

        <!-- news-section -->
        <section class="news-section sec-pad bg-color-1" style="padding-top: 0px;">
            <div class="pattern-layer" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-10.png);"></div>
     
        </section>
        <!-- news-section end -->
     		
		<?php include("includes_tour/footer.php"); ?>		
		
    </div>

   <?php include("includes_tour/js.php"); ?>

</body>
</html>
