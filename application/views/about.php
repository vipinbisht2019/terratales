<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<title><?php echo $about[0]['page_name']; ?></title>

<?php include("includes_tour/css.php");?>  

</head>
<body>

    <div class="boxed_wrapper">

		<?php include("includes_tour/header.php");?> 
		
        <!-- Page Title -->
        <section class="page-title centred" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/background/page-title.jpg);">
            <div class="auto-container">
                <div class="content-box">
                    <h1><?php echo $about[0]['page_name']; ?></h1>
                    <p>Discover your next great adventure</p>
                </div>
            </div>
        </section>
        <!-- End Page Title -->

        <!-- place-style-three -->
        <section class="place-style-three sec-pad bg-color-1">
            <div class="anim-icon">
                <div class="icon anim-icon-1" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
                <div class="icon anim-icon-2" style="background-image: url(<?php echo base_url(); ?>assets/tours/images/shape/shape-18.png);"></div>
            </div>
			
			
            <div class="auto-container">
                <div class="row clearfix">
                    <div class="col-lg-12 col-md-12 col-sm-12 content-column">
                        <div class="content_block_3">
                            <div class="content-box">
                               
                                <div class="text">
								
								<?php echo $about[0]['page_description']; ?>
								<!--
									<h3>Why Globe 1 ?</h3>
                                    <p>We delve into the soul of India, and let our clients experience a truly unique and authentic flavor of this mesmerizing part of the world We use our extensive knowledge and research to explore fresh concepts and innovative ideas to produce customized Travel programs. Travel with Globe 1 is traveling with style and complete satisfaction. We believe that travel is extremely a personal experience and our endeavor is to make our customer happy. It is our passion to make the world aware of the culture, colors, seasons, people, cuisine, festivals, geography, customs, traditions, art, architecture, dance and music of India.</p>
									
									<h3>How are we different?</h3>
                                    <p>Nobody gives you India like we do. We take pride in transforming each itinerary into an experience to remember and memories to cherish. Our travel and tour packages aptly maintain the fares at competent rates and other charges like consultation, planning, luxury hotel reservation services and tour designing charges etc. are very nominal so as to extend affordability to our customers. We are committed to provide quality and excellence to our customers. Our young and dynamic team of professionals with diversified backgrounds provides assistance as per the travel requirements of the customers.</p>	

									<p>Our entire work process is carried out in a manner to provide complete satisfaction to our clients. We believe in having long term business relations with all our business partners due to which we give foremost importance to our customer’s satisfaction.</p>									
									
									
									<h3>Travel Tips</h3>
									<p>Much before you start your trip, we provide you assurances from our end, some tips about India and also a check list to keep in mind : -</p>
									
                                    <p><b>Conversion of Currency:-</b>Since the Indian currency is not easily available outside India, you can buy Indian rupees from the exchange counter just after the immigration. Most of the hotels in India also facilitate you with the exchange of currency. Please do not forget to collect the receipt of the exchange as it helps you for the re conversion at the time of departure.</p>
									
									
									<p><b>Health precautions:-</b>We recommend to take health tips from your physician before starting your journey and also carry some basic health care medication, though these medicines are available in most parts of India but since every individual is used to particular brands therefore it is advisable to carry them with you. Stick to bottled water and soft drinks. Please eat moderately for few days and get used to the changes. Generally travelers get themselves insured before starting their journey which is highly recommendable by us also, please make sure it should also include repatriation cost.</p>
									
									
									<p><b>Photography:-</b>Though photography is allowed at most of the places but in some temples the cameras are not at all allowed and for carrying cameras in monuments and wildlife parks there is a fee. Video cameras have a higher fee which is not included in your Tour fee and has to be paid directly at the entrance.</p>
									
									
									<p><b>Laundry/Hair dryer:-</b>In remote areas, hair dryer and laundry service may not be available, to carry a portable iron and a hair dryer would be a good idea.</p>
									
									<p><b>Electrical appliances:-</b>A universal adapter is needed to use electric appliances as the voltage in India is 220 Volts and there may not be a compatibility. It can be bought from the airport you fly from or is easily available at the electrical shops in metro cities.</p>
									
									<p><b>Check In – Check-out:-</b>Our representatives are always there to receive you and see you off at the check-inn and check-out at the airport till the extent they can. Since our representatives tend to take you little early to be on the safer side for check in at the time of departure from India and you may have lot of time in hand after the security check, please carry some material to read. To carry any battery, sharp object and liquids like remote controllers, nail cutter, scissors and lotion in hand bag/cabin bag will be objectionable from security point of view, the same can be carried in check-in baggage.</p>
							
									<p><b>Shopping:-</b>India is a well know destination for handicraft items and miniature paintings, gemstones, cotton and silk carpets and much more. Please check the level of duty on import in your country. Vat is available on all goods above $400 even if an item is exempt from other import duties.</p>
									
									<p><b>Clothes and accessories:-</b>Smart casuals are acceptable everywhere. Please carry light and cotton clothes during the day with a pair of comfortable walking shoes. You may please carry your sun shades and a sun hat handy at the time of sight seeing.</p>
															
                                    <p>It is advisable to avoid sleeveless and short skirts at the temples and monuments. You may also be asked to remove your shoes therefore you may wear little thick socks to avoid any kind of discomfort as floors of some monuments get hot in the summer.</p>
									
									 <p>Temperature in Northern India is on the lower side from December till February end especially the mountains are cold and it snows in mid-winter in many of the hill stations including Shimla, Mussoorie, Darjeeling and Manali, we recommend you to carry adequate warm clothes. Middle segment hotels and lodges do not have centralized heating system and may not be carpeted. It is advised to carry your sleeping clothes and slippers.</p>
									        

-->											
                                </div>
                            </div>
                        </div>
                    </div>
                   
                </div>
            </div>
       
	   </section>
        <!-- place-style-three end -->
       
        <?php include("includes_tour/footer.php"); ?>		
		
    </div>

    <!-- jquery plugins -->
    
	<?php include("includes_tour/js.php"); ?>   

</body>
</html>
