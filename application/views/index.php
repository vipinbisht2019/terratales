<?php //error_reporting(0);?>
<!DOCTYPE html>
<html>
	<head>
		<meta charset="utf-8">
		<title>Terratales</title>
		<?php include('includes/css.php');?>
	    <style>
	    	body{ overflow: hidden; }
		</style>
	</head>
	<body>
      	<!--<div class="row">
      		<div class="work">
	            <div class="effect-sadie">
	            	<img src="images/logo.png" style="display: block;margin-left: auto;margin-right: auto;width: 200px;">
	            </div>
	        </div>
      	</div>-->
		<div id="wrap">
	    <!-- CONTENT START -->
		    <div class="content">
	      	<!-- Portfolio -->
	        	<div class="portfolio">
	        		<div class="work">
	                	<div class="grid">
	                		<section id="demos">
								<div class="owl-carousel owl-theme">
								    <div class="item">
								        <img src="<?php echo base_url('assets/images/hotel-first-image1.jpg');?>">
								    </div>
								    <div class="item">
										<img src="<?php echo base_url('assets/images/hotel-first-image2.jpg');?>">
								    </div>
								    <div class="item">
								     	<img src="<?php echo base_url('assets/images/hotel-first-image3.jpg');?>">
								    </div>
									<div class="item">
										<img src="<?php echo base_url('assets/images/hotel-first-image4.jpg');?>">
								    </div>
								</div>
						  </section>
							<figure class="effect-sadie" style="position: absolute;bottom: 33px;height: 100%;width: 50%">
								
								<div class="pearl-detail1" style="position: relative;right:0%;top: 53.9%;background: #cececed1;padding-bottom: 29px;padding-top: 20px;width: 55%;float:right">
									<img src="<?php echo base_url('assets/images/logo.png');?>" alt="" style="max-width: 245px;z-index: 19;position: relative;">
									<h5 style="position: relative;margin-top: 0%;left: 0%;">Hotel Marketing</h5>
									<button style="position: relative;left: 0%;margin-top: 5%"><a href="<?php echo base_url('hotel'); ?>" target="_blank">Enter Site</a></button>
								</div>
								
		                		<!--<div class="image"><img src="images/hotel-experiences.jpg" alt=""></div>-->
		                        
		                        <figcaption style="width: 50%;">
									
									
									
									<a href="<?php echo base_url('hotel'); ?>" target="_blank"></a>
								</figcaption>
		                        
		                    </figure>
	                    </div>
	                </div>
	            	<!--<div class="work">
	                	<div class="grid">
							<figure class="effect-sadie">
								
								<div class="pearl-detail" style="background: #cececed1;padding-top: 20px;
    padding-bottom: 21px;">
									<img src="<?php //echo base_url('assets/images/logo.png');?>" alt="">
									<h5>Hotel Marketing</h5>
									<button><a href="http://122.176.21.183/2020/projects/globe1-terratales/">Enter Site</a></button>
								</div>
								
		                		<div class="image"><img src="<?php //echo base_url('assets/images/hotel-marketing.jpg');?>" alt=""></div>
		                        
		                        <figcaption>
									<a href="<?php //echo base_url('hotel'); ?>" target="_blank"></a>
								</figcaption>
		                        
		                    </figure>
	                    </div>
	                </div>-->
					
	                <div class="work">
	                	<div class="grid">
	                		<section id="demos">
								<div class="owl-carousel owl-theme">
								    <div class="item">
								        <img src="<?php echo base_url('assets/images/slider-1.jpg');?>">
								    </div>
								    <div class="item">
										<img src="<?php echo base_url('assets/images/slider-2.jpg');?>">
								    </div>
								    <div class="item">
								     	<img src="<?php echo base_url('assets/images/slider-3.jpg');?>">
								    </div>
									<div class="item">
										<img src="<?php echo base_url('assets/images/slider-4.jpg');?>">
								    </div>
								</div>
						  </section>
							<figure class="effect-sadie" style="position: absolute;bottom: 33px;height: 100%;width: 50%">
								
								<div class="pearl-detail" style="position: relative;left:0%;top: 53.9%;background: #cececed1;padding-bottom: 29px;padding-top: 20px;width: 55%;">
									<img src="<?php echo base_url('assets/images/logo.png');?>" alt="" style="max-width: 245px;z-index: 19;position: relative;">
									<h5 style="position: relative;margin-top: 0%;left: 0%;">Experiences</h5>
									<button style="position: relative;left: 0%;margin-top: 5%"><a href="tour-packages/index.html" target="_blank">Enter Site</a></button>
								</div>
								
		                		<!--<div class="image"><img src="images/hotel-experiences.jpg" alt=""></div>-->
		                        
		                        <figcaption style="width: 50%;">
									
									
									
									<a href="<?php echo base_url('home'); ?>" target="_blank"></a>
								</figcaption>
		                        
		                    </figure>
	                    </div>
	                </div>
	            </div>
	        	<!-- Portfolio -->
	        </div>
	        <!-- CONTENT END -->

			<?php include('includes/footer.php');?>
	    
	    </div>
		<script>
	    	$(document).ready(function() {
              var owl = $('.owl-carousel');
              owl.owlCarousel({
			  animateOut: 'fadeOut',
                items: 1,
                loop: true,
                margin: 10,
                autoplay: true,
                autoplayTimeout: 2000,
                autoplayHoverPause: true
              });
            })
	    </script>
	</body>
</html>