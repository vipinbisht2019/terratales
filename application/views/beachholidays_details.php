<?php // echo "<pre>"; print_r($destiDetails); die; 

// echo $destiDetails['tourGenInfo']['TourName']; 
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title>Beach Holidays Detail</title>

<?php include("includes_tour/css.php");?>  

</head>
<body>

    <div class="boxed_wrapper">

		<?php include("includes_tour/header.php");?>  
    
        <!-- Page Title -->
        <section class="page-title style-three" style="background-image: url(<?php echo base_url(); ?>uploads/tourimage/<?php echo $destiDetails['tourGenInfo']['tourheaderimage']; ?>);">
            <div class="auto-container">
                <div class="inner-box">
                    <div class="rating"><span><i class="fas fa-star"></i>8.0 Superb</span></div>
                    <h2><?php echo $destiDetails['tourGenInfo']['TourName']; ?></h2>               
                </div>
            </div>
        </section>
        <!-- End Page Title -->


        <!-- tour-details -->
        <section class="tour-details">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-8 col-md-12 col-sm-12 content-side">
                        <div class="tour-details-content">
                            <div class="inner-box">
                                <div class="text">
                                    <h2>Overview</h2>
                                    <p><?php echo $destiDetails['tourGenInfo']['TourDescription']; ?></p>
                                    <ul class="info-list clearfix">
                                        <li><i class="far fa-clock"></i><?php echo $destiDetails['tourGenInfo']['NoofDay']; ?> Days</li>
                                        <li><i class="far fa-clock"></i><?php echo $destiDetails['tourGenInfo']['NoofNight']; ?> Nights</li>
                                        <li><i class="far fa-map"></i>
										<?php 
										$result = '';
										foreach($destiDetails['tourIternityInfo'] as $tourIternityInfo_row) { 
										?>
										<!-- Delhi – Agra – Jaipur - Delhi -->
										<?php $result .= $tourIternityInfo_row['city_id']." - "; ?>  
										<?php } 
										$result = rtrim($result," - ");
										echo $result;
										
										?>
										</li>
                                    </ul>
                                </div>
                            </div>
                          
                            <div class="tour-plan">
                                <div class="text">
                                    <h2>Tour Plan</h2>
                                <!--    <p>Aute irure dolor in reprehenderit in voluptate velit esse cillum dolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p> -->
                                </div>
                                <div class="content-box">
								
								<?php foreach($destiDetails['tourIternityInfo'] as $tourIternityInfo_row) { ?>
								
                                    <div class="single-box">
                                        <span><?php echo $tourIternityInfo_row['ItenaryDay']; ?></span>
                                        <h3>Day <?php echo $tourIternityInfo_row['ItenaryDay']; ?> – <?php echo $tourIternityInfo_row['ItineraryTitle']; ?> </h3>
                                        <p><?php echo $tourIternityInfo_row['Description']; ?></p>
                                       
                                    </div>
									
								<?php } ?>	
									
								<!--	
                                    <div class="single-box">
                                        <span>02</span>
                                        <h3>Day 02 – SHEKHAWATI / BIKANER (200 KM / 04H00) </h3>
                                        <p>Post breakfast, you have the option of taking the early morning super-fast train to Agra which normally takes 02 hours, or else you have the option of driving all the way to Agra for approx. 04 hours. On arrival at Agra check-in at the Hotel for overnight stay. Afternoon explore Agra Fort and Taj Mahal.</p>
                                       
                                    </div>
                                 -->
									
									
                                    <p>Today you will be transferred back to Delhi airport / Jaipur airport for your onward flight.</p>
                                </div>
                            </div>
                          
						  <?php 
						  if(count($destiDetails['tourgallary_morephoto']) > 0)
										{
											?>
                            <div class="photo-gallery">
                                <div class="text">
                                    <h2>Photo Gallery</h2>
                                   
                                </div>
                                <div class="image-box clearfix">
								
								<?php 
									
									foreach($destiDetails['tourgallary_morephoto'] as $tourgallary_morephoto_row) 
										{
								?>
								<figure class="image">
								   <img src="<?php echo base_url(); ?>uploads/gallary/<?php echo $tourgallary_morephoto_row['pitchure']; ?>" alt="">
									<a href="<?php echo base_url(); ?>uploads/gallary/<?php echo $tourgallary_morephoto_row['pitchure']; ?>" class="view-btn lightbox-image" data-fancybox="gallery"><i class="icon-Plus"></i></a>
								</figure>
									
								<?php }  ?>
																		
                                </div>
                            </div>
						<?php } ?>
                       
                            <div class="comment-box">
                                <div class="text">
                                    <h2>Leave Your Comments</h2>
                                    <p>Enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex commodo consequat duis aute irure dolor.</p>
                                    <!--<ul class="list clearfix">
                                        <li>
                                            <h5>Accommodation:</h5>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="fas fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </li>
                                        <li>
                                            <h5>Transport:</h5>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </li>
                                        <li>
                                            <h5>Comfort:</h5>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </li>
                                        <li>
                                            <h5>Food:</h5>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </li>
                                        <li>
                                            <h5>Hospitality:</h5>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                            <i class="far fa-star"></i>
                                        </li>
                                    </ul>-->
                                </div>
                                <form action="http://azim.commonsupport.com/Travio/tour-details.html" method="post" class="comment-form">
                                    <div class="row clearfix">
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="text" name="name" placeholder="Your Name" required="">
                                        </div>
                                        <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                            <input type="email" name="email" placeholder="Email Address" required="">
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <input type="text" name="review" placeholder="Review Title" required="">
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                            <textarea name="message" placeholder="Write Message"></textarea>
                                        </div>
                                        <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                            <button type="submit" class="theme-btn">Submit Now</button>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-12 col-sm-12 sidebar-side">
                        <div class="default-sidebar tour-sidebar ml-20">
                            <div class="form-widget">
                                <div class="widget-title">
                                    <h3>Book This Tour</h3>
                                </div>
                                <form action="http://azim.commonsupport.com/Travio/tour-details.html" method="post" class="tour-form">
                                    <div class="form-group">
                                        <input type="text" name="name" placeholder="Your Name" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="email" name="email" placeholder="Your Email" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="phone" placeholder="Phone" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="tickets" placeholder="Tickets" required="">
                                    </div>
                                    <div class="form-group">
                                        <input type="text" name="date" placeholder="dd/mm/yy" id="datepicker">
                                    </div>
                                    <div class="form-group">
                                        <textarea name="message" placeholder="Message"></textarea>
                                    </div>
                                    <div class="form-group message-btn">
                                        <button type="submit" class="theme-btn">Book Tour</button>
                                    </div>
                                </form>
                            </div>
                            <div class="sidebar-widget downloads-widget">
                                <div class="widget-title">
                                    <h3>Downloads</h3>
                                </div>
                                <div class="widget-content">
                                    <ul class="download-links clearfix">
                                        <li><a href="destination-details.html">Travel Direction<i class="fas fa-download"></i></a></li>
                                        <li><a href="destination-details.html">Documetation<i class="fas fa-download"></i></a></li>
                                        <li><a href="destination-details.html">Logo & Assets<i class="fas fa-download"></i></a></li>
                                    </ul>
                                </div>
                            </div>
                            <div class="advice-widget">
                                <div class="inner-box" style="background-image: url(assets/images/resource/advice-1.jpg);">
                                    <div class="text">
                                        <h2>Get <br />25% Off <br />On New York Tours</h2>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- tour-details end -->

       <?php include("includes_tour/footer.php"); ?>
		
    </div>
	
	<?php include("includes_tour/js.php"); ?>

</body>
</html>
