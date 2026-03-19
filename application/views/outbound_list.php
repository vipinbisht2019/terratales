<?php // echo $tourname; die; 
 //	echo "<pre>";  print_r($outboundsublist); die;
 // echo "<pre>";  print_r($outboundsublist[0]['loctourList']);  die;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title>Outbound List</title>

<?php include("includes_tour/css.php");?>  

</head>

<!-- page wrapper -->
<body>

    <div class="boxed_wrapper">

       <?php include("includes_tour/header.php");?>  

        <!-- Page Title -->
        <section class="page-title style-two centred" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/background/page-title-2.jpg);">
            <div class="auto-container">
                <div class="content-box">
                    <h1><?php  echo ucfirst($countryName); ?> / <?php  echo ucfirst($tourname); ?></h1>                    
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- tours-page-section -->
	<!--	 <section class="tours-page-section"> -->
        <section class="">
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-side">
                      
                        <div class="wrapper grid">
                            <div class="tour-grid-content">
                                <div class="row clearfix">
								<?php 
								// echo count($outboundsublist[0]['loctourList']);  
								foreach($outboundsublist[0]['loctourList'] as $destination_row)  
								{
									 $locations_name = str_replace(" ","-",$destination_row['locationsName']);
									// $destination_row['locationsName'];
								?>
                                    <div class="col-lg-4 col-md-4 col-sm-12 tour-block">
                                        <div class="tour-block-one">
                                            <div class="inner-box">
                                                <figure class="image-box">
                                      <img src="<?php echo base_url(); ?>uploads/tourimage/<?php  echo $destination_row['homeimage']; ?>" alt="">
                                        <a href="<?php echo base_url(); ?><?php echo $countryName; ?>/detail/<?php echo strtolower($locations_name); ?>/<?php echo strtolower($destination_row['tour_slug']); ?>"><i class="fas fa-link"></i></a>
                                                </figure>
                                                <div class="lower-content">
                                                    <div class="rating"><span><i class="fas fa-star"></i>8.0 Superb</span></div>
                                                   
												  <h3><a href="<?php echo base_url(); ?><?php echo $countryName; ?>/detail/<?php echo strtolower($locations_name); ?>/<?php echo strtolower($destination_row['tour_slug']); ?>"><?php echo $destination_row['TourName']; ?></a></h3>   
												   
													<?php echo substr($destination_row['TourDescription'],0,150); ?>
                                                    <div class="btn-box">
     <a href="<?php echo base_url(); ?><?php echo $countryName; ?>/detail/<?php echo strtolower($locations_name); ?>/<?php echo strtolower($destination_row['tour_slug']); ?>">View Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
								<?php  }  ?>
									
                                <!--    <div class="col-lg-6 col-md-6 col-sm-12 tour-block">
                                        <div class="tour-block-one">
                                            <div class="inner-box">
                                                <figure class="image-box">
                                                    <img src="<?php  echo base_url(); ?>assets/tours/images/tour/tour-2.jpg" alt="">
                                                    <a href="tour-details.html"><i class="fas fa-link"></i></a>
                                                </figure>
                                                <div class="lower-content">
                                                    <div class="rating"><span><i class="fas fa-star"></i>8.0 Superb</span></div>
                                                    <h3><a href="tour-details.html">Roopkund Trek, Uttarakhand</a></h3>                                                   
                                                    <p>Lorem ipsum dolor amet consectetur adipiscing sed.</p>
                                                    <div class="btn-box">
                                                        <a href="tour-details.html">View Details</a>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									-->
																		
                                </div>
                            </div>													
							
                        </div>
						
                <!--    <div class="pagination-wrapper">
                            <ul class="pagination clearfix">
                                <li><a href="tour-1.html" class="current">1</a></li>
                                <li><a href="tour-1.html">2</a></li>
                                <li><a href="tour-1.html">3</a></li>
                                <li><a href="tour-1.html"><i class="icon-Right-Arrow"></i></a></li>
                            </ul>
                        </div>
				-->
						
                    </div>
					                   
                </div>
            </div>
        </section>
        <!-- tours-page-section end -->

		<?php include("includes_tour/footer.php"); ?> 
		
    </div>
	
	 <?php include("includes_tour/js.php"); ?>

</body>
</html>
