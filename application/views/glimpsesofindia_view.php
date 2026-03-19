<?php 
/*
echo "<pre>";
print_r($glimpsesofindia_smallGallery);
die;
*/
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title><?php echo $glimpsesofindia[0]['name']; ?></title>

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

    .left-slide > div p{
        color: #fff;
        font-size: 17px;
        font-weight: 500;
        padding: 30px;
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
    <section class="page-title centred" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/background/page-title-5.jpg);">
            <div class="auto-container">
                <div class="content-box">
                    <h1><?php echo $glimpsesofindia[0]['name']; ?></h1>
                </div>
            </div>
        </section>
		
        <section class="about-style-three bg-color-1">
      
            <div class="">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content_block_3">
                            <div class="content-box">
                              <!--  <div class="auto-container">
                                    <div class="text">
                                        <p>hello <?php // echo $glimpsesofindia[0]['Description']; ?></p>
                                    </div>
                                </div> -->
                                <div class="slider-container">
								
                                  <div class="left-slide">
                                   
								   <?php if(!empty($glimpsesofindia[0]['desc1'])) { ?>
								   <div style="background-color: rgb(254,160,0)">                                     
                                      <p><?php echo $glimpsesofindia[0]['desc1']; ?></p>
                                    </div>									
									<?php } ?>									
																		
                                  </div>
								  
                                  <div class="right-slide">
								  
									<?php if(!empty($glimpsesofindia[0]['galleryimage1'])) { ?>
                                    <div style="background-image: url('<?php echo base_url(); ?>uploads/tour/<?php echo $glimpsesofindia[0]['galleryimage1']; ?>');">
									</div>
									<?php } ?>									
																	
                                  </div>
								  
                            <!--    <div class="action-buttons">
                                    <button class="down-button">
                                      <i class="fas fa-arrow-down"></i>
                                    </button>
                                    <button class="up-button">
                                      <i class="fas fa-arrow-up"></i>
                                    </button>
                                </div> -->
								  
                                </div>


                                <div class="auto-container">

                                    <div class="main-content">
                                        <h4>All Glimpses Of India</h4>
                                        <div class="owl-carousel owl-theme">
										<?php 																				
										foreach($glimpsesofindia_smallGallery as $gallery_row) {
										?>
                                            <div class="item">
												<a href="<?php echo base_url();?>glimpsesofindia/<?php echo $gallery_row['url'];?>">
												  <img src="<?php echo base_url(); ?>uploads/tour/<?php echo $gallery_row['smallimage']; ?>" alt="">
												</a>
                                            </div>
										<?php } ?>
											                                          
                                        </div>
										
                                        <div class="owl-theme">
                                            <div class="owl-controls">
                                                <div class="custom-nav owl-nav"></div>
                                            </div>
                                        </div>
										
                                    </div>
                                </div>
                               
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
