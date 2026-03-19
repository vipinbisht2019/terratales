<?php 
/*
echo "<pre>";
print_r($experiences_smallGallery);
die;
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title><?php echo $experiences[0]['expname']; ?></title>

<?php include("includes_tour/css.php");?>  
<style>
    .slider-container {
      position: relative;
      overflow: hidden;
      width: 100vw;
      height: 100vh;
    }

    .left-slide {
      height: 100%;
      width: 35%;
      position: absolute;
      top: 0;
      left: 0;
      transition: transform 0.5s ease-in-out;
    }

    .left-slide > div {
      height: 100%;
      width: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      justify-content: center;
      color: #fff;
    }

    .left-slide h1 {
      font-size: 40px;
      margin-bottom: 10px;
      margin-top: -30px;
    }

    .right-slide {
      height: 100%;
      position: absolute;
      top: 0;
      left: 35%;
      width: 65%;
      transition: transform 0.5s ease-in-out;
    }

    .right-slide > div {
      background-repeat: no-repeat;
      background-size: cover;
      background-position: center center;
      height: 100%;
      width: 100%;
    }

    /*button {
      background-color: #fff;
      border: none;
      color: #aaa;
      cursor: pointer;
      font-size: 16px;
      padding: 15px;
    }*/

    button:hover {
      color: #222;
    }

    button:focus {
      outline: none;
    }

    .slider-container .action-buttons button {
      position: absolute;
      left: 35%;
      top: 50%;
      z-index: 100;
      padding: 15px;
    }

    .slider-container .action-buttons .down-button {
      transform: translateX(-100%);
      border-top-left-radius: 5px;
      border-bottom-left-radius: 5px;
    }

    .slider-container .action-buttons .up-button {
      transform: translateY(-100%);
      border-top-right-radius: 5px;
      border-bottom-right-radius: 5px;
    }
    .owl-theme .owl-dots .owl-dot{
        position: relative;
        left: 50%;
    }
    .content_block_3 .content-box .image-box{ margin-bottom: 0px; }

    .main-content {
          position: relative;
          margin-top: 25px;
        }
        .main-content h4{ padding: 20px 0 }
        .main-content .owl-theme .custom-nav {
          position: absolute;
          top: 20%;
          left: 0;
          right: 0;
        }
        .main-content .owl-theme .custom-nav .owl-prev, .main-content .owl-theme .custom-nav .owl-next {
          position: absolute;
          height: 100px;
          color: inherit;
          background: none;
          border: none;
          z-index: 100;
        }
        .main-content .owl-theme .custom-nav .owl-prev i, .main-content .owl-theme .custom-nav .owl-next i {
          font-size: 2.5rem;
            color: #838383;
            font-weight: 400;
            background: #ffffffcf;
            padding: 5px 17px;
            border-radius: 50%;
        }
        .main-content .owl-theme .custom-nav .owl-prev {
          left: -65px;top: 65px;
        }
        .main-content .owl-theme .custom-nav .owl-next {
          right: -65px;top: 65px;
        }

</style>
</head>
<body>

    <div class="boxed_wrapper">

		<?php include("includes_tour/header.php");?> 

        <!-- Page Title -->
        <section class="page-title centred" style="background-image: url(<?php echo base_url(); ?>uploads/tour/<?php echo $experiences[0]['Photo']; ?>);">
            <div class="auto-container">
                <div class="content-box">
                    <h1><?php echo $experiences[0]['expname']; ?></h1>
                </div>
            </div>
        </section>
		
        <section class="about-style-three bg-color-1">
         <!--   <div class="pattern-layer" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-4.png);">
			</div>
            <div class="anim-icon">
                <div class="icon anim-icon-1" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-2.png);"></div>
                <div class="icon anim-icon-2" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
                <div class="icon anim-icon-3" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
            </div>
			-->
            <div class="">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content_block_3">
                            <div class="content-box">
                                <div class="auto-container">
                                    <div class="text">
                                        <p><?php echo $experiences[0]['Description']; ?></p>
                                    </div>
                                </div>
                                <div class="slider-container">
								
                                  <div class="left-slide">
                                   
								   <?php if(!empty($experiences[0]['desc4'])) { ?>
								   <div style="background-color: lightgreen">                                     
                                      <p><?php echo $experiences[0]['desc4']; ?></p>
                                    </div>									
									<?php } ?>
									
									<?php if(!empty($experiences[0]['desc3'])) { ?>
									<div style="background-color: lightgreen">                                      
                                      <p><?php echo $experiences[0]['desc3']; ?></p>
                                    </div>
									<?php } ?>
									
									<?php if(!empty($experiences[0]['desc1'])) { ?>
                                    <div style="background-color: lightgreen">                                     
                                      <p><?php echo $experiences[0]['desc2']; ?></p>
                                    </div>
									<?php } ?>
									
									<?php if(!empty($experiences[0]['desc1'])) { ?>
                                    <div style="background-color: lightgreen">                                     
                                      <p><?php echo $experiences[0]['desc1']; ?></p>
                                    </div>
									<?php } ?>
																		
                                  </div>
								  
                                  <div class="right-slide">
								  
									<?php if(!empty($experiences[0]['galleryimage1'])) { ?>
                                    <div style="background-image: url('<?php echo base_url(); ?>uploads/tour/<?php echo $experiences[0]['galleryimage1']; ?>');">
									</div>
									<?php } ?>
									
									<?php if(!empty($experiences[0]['galleryimage2'])) { ?>
									<div style="background-image: url('<?php echo base_url(); ?>uploads/tour/<?php echo $experiences[0]['galleryimage2']; ?>');">
									</div>
									<?php } ?>
									
									<?php if(!empty($experiences[0]['galleryimage3'])) { ?>
									<div style="background-image: url('<?php echo base_url(); ?>uploads/tour/<?php echo $experiences[0]['galleryimage3']; ?>');">
									</div>
									<?php } ?>
									
									<?php if(!empty($experiences[0]['galleryimage4'])) { ?>
									<div style="background-image: url('<?php echo base_url(); ?>uploads/tour/<?php echo $experiences[0]['galleryimage4']; ?>');">
									</div>
									<?php } ?>
									
								<!--	
                                    <div style="background-image: url('https://images.unsplash.com/photo-1519378058457-4c29a0a2efac?ixid=MXwxMjA3fDB8MHxzZWFyY2h8Mnx8Zmxvd2Vyc3xlbnwwfHwwfA%3D%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=1296&q=60');">
									</div>
									
                                    <div style="background-image: url('https://images.unsplash.com/photo-1490750967868-88aa4486c946?ixid=MXwxMjA3fDB8MHxzZWFyY2h8M3x8Zmxvd2Vyc3xlbnwwfHwwfA%3D%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=1296&q=60');">
									</div>
                                    <div style="background-image: url('https://images.unsplash.com/photo-1462275646964-a0e3386b89fa?ixid=MXwxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHw%3D&ixlib=rb-1.2.1&auto=format&fit=crop&w=1400&q=80');">
									</div>
									-->
									
									
                                  </div>
								  
                                <div class="action-buttons">
                                    <button class="down-button">
                                      <i class="fas fa-arrow-down"></i>
                                    </button>
                                    <button class="up-button">
                                      <i class="fas fa-arrow-up"></i>
                                    </button>
                                  </div>
                                </div>


                                <div class="auto-container">

                                    <div class="main-content">
                                        <h4>Explore All Experiences</h4>
                                        <div class="owl-carousel owl-theme">
										<?php 																				
										foreach($experiences_smallGallery as $gallery_row) {
										?>
                                            <div class="item">
												<a href="<?php echo base_url();?>experiences/<?php echo $gallery_row['url'];?>">
												  <img src="<?php echo base_url(); ?>uploads/tour/<?php echo $gallery_row['smallimage']; ?>" alt="">
												</a>
                                            </div>
										<?php } ?>
											
<!--                                            <div class="item">
                                                <img src="https://images.unsplash.com/photo-1513836279014-a89f7a76ae86?fit=crop&fm=jpg&h=800&q=80&w=1200" alt="Picture 2">
                                            </div> -->
                                          
                                        </div>
										
                                        <div class="owl-theme">
                                            <div class="owl-controls">
                                                <div class="custom-nav owl-nav"></div>
                                            </div>
                                        </div>
										
                                    </div>
                                </div>


                                <!--<div class="clients-carousel owl-carousel owl-theme owl-nav-none dots-style-one">
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Chadar Trek, Ladakh</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place1.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Roopkund Trek, Uttarakhand</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place2.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Caving, Meghalaya</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place3.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Bungee Jumping, Rishikesh</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place4.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Dune Bashing, Jaisalmer</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place5.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Skydiving, Mysore</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place6.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Scuba Diving, Andaman</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="assets/images/resource/place7.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>White Water Rafting, Rishikesh</h3>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="place-block-two">
                                        <div class="inner-box">
                                            <figure class="image-box"><img src="<?php echo base_url(); ?>assets/tours/images/resource/place8.jpg" alt=""></figure>
                                            <div class="text">
                                                <h3>Hot Air Balloon Ride, Jaipur</h3>
                                            </div>
                                        </div>
                                    </div>
                                </div>-->
                               
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </section>

		<?php include("includes_tour/footer.php"); ?>
       
    </div>

    <!-- jequery plugins -->
    
	<?php include("includes_tour/js.php"); ?>   
    <script>
        const sliderContainer = document.querySelector('.slider-container')
        const slideRight = document.querySelector('.right-slide')
        const slideLeft = document.querySelector('.left-slide')
        const upButton = document.querySelector('.up-button')
        const downButton = document.querySelector('.down-button')
        const slidesLength = slideRight.querySelectorAll('div').length

        let activeSlideIndex = 0

        slideLeft.style.top = `-${(slidesLength - 1) * 100}vh`

        upButton.addEventListener('click', () => changeSlide('up'))
        downButton.addEventListener('click', () => changeSlide('down'))

        const changeSlide = (direction) => {
            const sliderHeight = sliderContainer.clientHeight
            if(direction === 'up') {
                activeSlideIndex++
                if(activeSlideIndex > slidesLength - 1) {
                    activeSlideIndex = 0
                }
            } else if(direction === 'down') {
                activeSlideIndex--
                if(activeSlideIndex < 0) {
                    activeSlideIndex = slidesLength - 1
                }
            }

            slideRight.style.transform = `translateY(-${activeSlideIndex * sliderHeight}px)`
            slideLeft.style.transform = `translateY(${activeSlideIndex * sliderHeight}px)`
        }
    </script>

</body>
</html>
