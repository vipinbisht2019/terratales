<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title>Contact Us</title>

<?php include("includes_tour/css.php");?>  

</head>
<body>

    <div class="boxed_wrapper">

       <?php include("includes_tour/header.php");?>     

        <!-- Page Title -->
        <section class="page-title centred" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/background/page-title-5.jpg);">
            <div class="auto-container">
                <div class="content-box">
                    <h1>Contact</h1>
                    <p>Discover your next great adventure</p>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- contact-info-section -->
		
		<?php  echo $contact_us[0]['page_description']; ?>
		
	<!--	
        <section class="contact-info-section bg-color-1">
            <div class="anim-icon">
                <div class="icon anim-icon-1" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-3.png);"></div>
                <div class="icon anim-icon-2" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-3.png);"></div>
            </div>

            <div class="auto-container">
                <div class="sec-title" style="margin-bottom: 50px;text-align: center;">
                    <h6><b>Mobile –</b> <a href="tel: 9810362445" style="color: #061a3a">+91 9810362445</a>, <a href="tel: 9811311144" style="color: #061a3a">+91 9811311144</a></h6>
                    <h6><b>E-Mail –</b> <a href="mailto:gita@terratales.in" style="color: #061a3a">gita@terratales.in</a>, <a href="mailto:sales@terratales.in" style="color: #061a3a">sales@terratales.in</a>, <a href="mailto:info@terratales.in" style="color: #061a3a">info@terratales.in</a></h6>
                </div>
                <div class="row clearfix">
                    
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-info-box wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-Location"></i></div>
                                <h3>Bengaluru Office</h3>
                                <p><b>Mobile:</b> +91 9677088300, <br>+91 9810732411</p>
                                <p><b>Landline:</b> +91 80 40936051</p>
                                <p><b>E-mail:</b> info@leisureinfinitetours.com</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-info-box wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-Location"></i></div>
                                <h3>Delhi Office</h3>
                                <p>C-6 / 6353, Vasant Kunj, <br>New Delhi - 110 070</p>
                                <p><b>Landline:</b> 011 49093135</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4 col-md-6 col-sm-12 info-column">
                        <div class="single-info-box wow fadeInUp animated animated" data-wow-delay="00ms" data-wow-duration="1500ms">
                            <div class="inner-box">
                                <div class="icon-box"><i class="icon-Location"></i></div>
                                <h3>Rajasthan Office</h3>
                                <p><b>Mobile:</b> +91-9414048535</p>
                                <p><b>E-mail:</b> rajendra@rajasthanroutestrails.com</p>
                            </div>
                        </div>
                    </div>
                  
                </div>
            </div>
        </section>
		-->
        <!-- contact-info-section end -->

        <!-- contact-section -->
        <section class="contact-section">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-6 col-md-12 col-sm-12 content-column">
                        <div class="content_block_5">
                            <div class="content-box">
                                <div class="sec-title">
                                    <!--<p>Get in touch</p>-->
                                    <h2>Feel Free to Contact with us</h2>
                                </div>
                                <div class="text">
                                    <p>Lorem ipsum dolor sit amet consectetur adipiscing elit sed do eiu smod tempor incididunt ut labore dolore magna aliqua. Quis ultrices ipsum suspen ultrices gravida Risus commodo.</p>
                                </div>
                                
                                <div class="form-inner">
								
								<div class="col-md-12 col-xs-12 members margin_top">  
					       <?php
							if($contact_msg = $this->session->flashdata('contact')) 
							{  ?>                                    
							  <div class="alert alert-success alert-dismissable">
								<center><?php echo $contact_msg; ?></center>
							  </div>                                    
							<?php  } ?>
					</div>
								
                                    <form method="post" action="<?php echo base_url(); ?>contact/contactAdd" id="contact-form" class="default-form"> 
                                        <div class="row clearfix">
                                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                <input type="text" name="first_name" placeholder="Your Name" required="" />
                                            </div>											
											<div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                                <input type="text" name="state" placeholder="Subject" required="" />
                                            </div>
											
                                            <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                                <input type="email" name="email" placeholder="Email Address" required="" />
                                            </div>
                                            <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                                <input type="text" name="mobile_no" placeholder="Phone Number" required="" />
                                            </div>
                                            
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                                <textarea name="address" placeholder="Write Message"></textarea>
                                            </div>
                                            <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                             <!--   <button class="theme-btn" type="submit" name="submit-form">Submit Now</button> -->
												 <input  class="theme-btn" type="submit" value="Submit Now">
                                            </div>
                                        </div>
                                    </form>
									
                                </div>
                                <p><b>Follow us on:</b></p>
                                <ul class="social-links clearfix">
                                    <li><a href="#"><i class="fab fa-facebook-f"></i></a></li>
                                    <li><a href="#"><i class="fab fa-google-plus-g"></i></a></li>
                                    <li><a href="#"><i class="fab fa-twitter"></i></a></li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-12 col-sm-12 form-column">

                        <!--<div class="form-inner">
                            <form method="post" action="http://azim.commonsupport.com/Travio/sendemail.php" id="contact-form" class="default-form"> 
                                <div class="row clearfix">
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="text" name="username" placeholder="Your Name" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-12 form-group">
                                        <input type="email" name="email" placeholder="Email Address" required="">
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="text" name="phone" required="" placeholder="Phone Number">
                                    </div>
                                    <div class="col-lg-6 col-md-12 col-sm-12 form-group">
                                        <input type="text" name="subject" required="" placeholder="Subject">
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group">
                                        <textarea name="message" placeholder="Write Message"></textarea>
                                    </div>
                                    <div class="col-lg-12 col-md-12 col-sm-12 form-group message-btn">
                                        <button class="theme-btn" type="submit" name="submit-form">Submit Now</button>
                                    </div>
                                </div>
                            </form>
                        </div>-->
                    </div>
                </div>
            </div>
        </section>
        <!-- contact-section end -->

	<?php include("includes_tour/footer.php"); ?>      
		
    </div>

   <?php include("includes_tour/js.php"); ?>

</body>
</html>
