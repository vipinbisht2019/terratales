<?php  // echo "<pre>"; print_r($mainmenu_tour); die; 
error_reporting(0);
?>

 
 
 <!-- main header -->
        <header class="main-header style-one">
            <!-- header-lower -->
            <div class="header-lower">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo"><a href="<?php echo base_url(); ?>home"><img src="<?php echo base_url(); ?>assets/tours/images/logo.png" alt=""></a></figure>
                        </div>                        
						
						<div class="menu-area clearfix">
                            <!--Mobile Navigation Toggler-->
                            <div class="mobile-nav-toggler">
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                                <i class="icon-bar"></i>
                            </div>
                            <nav class="main-menu navbar-expand-md navbar-light">
                                <div class="collapse navbar-collapse show clearfix" id="navbarSupportedContent">
                                    <ul class="navigation clearfix">
									
									<?php foreach($mainmenu_tour as $key => $mainValue) { 
									
											$childMenu = count(@$mainValue['child']); 
							
									?> 
									 <li class="dropdown">
									 <a href="<?php if($mainValue['URL'] == "#") { echo "#"; } else { echo base_url(); ?><?php echo $mainValue['URL']; } ?>"><?php echo strtoupper($mainValue['MenuName']);?></a>
																 
									<?php if(count(@$mainValue['child']) > 0 ){ ?> 
                                       <ul>
									<?php foreach($mainValue['child'] as $key => $childValue){ 
									  
									//  $childMenu = count(@$mainValue['child']); 
							 	
									if($mainValue['child'][$key]['MenuName'] == $childValue['MenuName']){
									?>
                                   <li><a href="<?php echo base_url(); ?><?php echo $childValue['AssociatedId']?>"><?php echo @$childValue['MenuName']; ?></a></li>
										
									<?php } } ?>		
												
                                            </ul>
									<?php } ?>	
											
                                        </li>
									<?php } ?>
                                        
									<!--										
                                        <li class="dropdown"><a href="#">India</a>
                                            <ul>
                                                <li><a href="#">Inbound</a></li>
                                                <li><a href="#">Domestic</a></li>
                                            </ul>
                                        </li>									
                                     
                                        <li class="dropdown"><a href="#">Experiences</a>
                                            <ul>
                                                <li><a href="#">Tendu Leaf Pottery</a></li>
                                                <li><a href="#">Ranthambore Wildlife</a></li>
                                            </ul>
                                        </li>                                   
										
									-->
																				
                                    </ul>
                                </div>
                            </nav>
                        </div>
						
                        <ul class="menu-right-content clearfix">
                            <li class="search-box-outer">
                                <div class="dropdown">
                                    <button class="search-box-btn" type="button" id="dropdownMenu3" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-search"></i></button>
                                    <div class="dropdown-menu search-panel" aria-labelledby="dropdownMenu3">
                                        <div class="form-container">
                                            <form method="post" action="#">
                                                <div class="form-group">
                                                    <input type="search" name="search-field" value="" placeholder="Search...." required="">
                                                    <button type="submit" class="search-btn"><span class="fas fa-search"></span></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="user-link">
                                <a href="#"><i class="icon-Profile"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!--sticky Header-->
            <div class="sticky-header">
                <div class="auto-container">
                    <div class="outer-box">
                        <div class="logo-box">
                            <figure class="logo"><a href="#"><img src="<?php echo base_url(); ?>assets/tours/images/logo.png" alt=""></a></figure>
                        </div>
                        <div class="menu-area">
                            <nav class="main-menu clearfix">
                                <!--Keep This Empty / Menu will come through Javascript-->
                            </nav>
                        </div>
                        <ul class="menu-right-content clearfix">
                            <li class="search-box-outer">
                                <div class="dropdown">
                                    <button class="search-box-btn" type="button" id="dropdownMenu4" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><i class="far fa-search"></i></button>
                                    <div class="dropdown-menu search-panel" aria-labelledby="dropdownMenu4">
                                        <div class="form-container">
                                            <form method="post" action="#">
                                                <div class="form-group">
                                                    <input type="search" name="search-field" value="" placeholder="Search...." required="">
                                                    <button type="submit" class="search-btn"><span class="fas fa-search"></span></button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="user-link">
                                <a href="#"><i class="icon-Profile"></i></a>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </header>
        <!-- main-header end -->

        <!-- Mobile Menu  -->
        <div class="mobile-menu">
            <div class="menu-backdrop"></div>
            <div class="close-btn"><i class="fas fa-times"></i></div>
            
            <nav class="menu-box">
               <div class="nav-logo">
					<!-- <a href="#"><img src="<?php echo base_url(); ?>assets/tours/images/logo-2.png" alt="" title=""></a> -->
					<a href="<?php echo base_url(); ?>home"><img src="<?php echo base_url(); ?>assets/tours/images/logo.png" alt="" title=""></a>
			   </div>
                <div class="menu-outer"><!--Here Menu Will Come Automatically Via Javascript / Same Menu as in Header--></div>
                <div class="contact-info">
                    <h4>Contact Info</h4>
                    <ul>
                        <li>Chicago 84, Melborne City, USA</li>
                        <li><a href="tel:+88888000011">+</a></li>
                        <li><a href="mailto:info@example.com">info@example.com</a></li>
                    </ul>
                </div>
                <div class="social-links">
                    <ul class="clearfix">
                        <li><a href="#"><span class="fab fa-twitter"></span></a></li>
                        <li><a href="#"><span class="fab fa-facebook-square"></span></a></li>
                        <li><a href="#"><span class="fab fa-pinterest-p"></span></a></li>
                        <li><a href="#"><span class="fab fa-instagram"></span></a></li>
                        <li><a href="#"><span class="fab fa-youtube"></span></a></li>
                    </ul>
                </div>
            </nav>
        </div><!-- End Mobile Menu -->