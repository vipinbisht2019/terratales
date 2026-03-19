<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
    <meta charset="utf-8">
    <title>Hotel Detail</title>

    <!-- Begin Meta Tags -->
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <meta name="description" content=""/>
    <meta name="keywords" content=""/>
    <meta name="author" content=""/>
    <!-- End Meta Tags -->

    <link rel="icon" href="assets/images/icon_light.png" />

    <!-- Begin Stylesheets -->
    <?php include('includes/css.php');?>
    <!-- End Stylesheets -->    

    <style>
        main p{ text-align: justify }
    </style>

</head>
<!-- End Head -->


<!-- Begin Body -->
<body class="fullscreen">



    <!-- Begin Header -->
    <?php include('includes/header.php');?>
    <?php //echo "<pre>"; print_r($hotelDetail['hotelHotelsImages']); ?>
    <main style="margin-left: -50px;width: 109%;height: auto">
        <img src="<?php echo base_url('uploads/hotel/');?><?php echo $hotelDetail['hotelDetails']['BigImage'];  ?>" style="width: 100%;">
        <h2 class="mb-1" style="text-align: center;color:#b33207;position: absolute;bottom: 10px;background: #ffffffb8;padding: 5px 30px;"><?php echo $hotelDetail['hotelDetails']['HotelName']; ?></h2>
    </main>

    <main class="mt-5" style="height:auto;">
        <div class="row space full">
            <div class="column three-fourth">
                <div class="content">
                    <div class="row space full">                      
                            <main class="gallery slideshow horizontal-nav flexslider full">
                    <ul class="slides">

                        <?php foreach ($hotelDetail['hotelSliderImages']  as $key => $hotelSliderImage) { ?>
                         
                      
                        <li style="background-image:url('http://122.176.21.183/2020/projects/terratales/uploads/hotel/<?php echo $hotelSliderImage['hotel_image'];?>');">
                            
                        </li>
                     <?php } ?>
                        <!-- <li style="background-image:url('http://122.176.21.183/2020/projects/terratales/assets/hotel/images/atmantan2.jpg');">
                          
                        </li>
                        <li style="background-image:url('http://122.176.21.183/2020/projects/terratales/assets/hotel/images/atmantan3.jpg');">
                          
                        </li>
                        <li style="background-image:url('http://122.176.21.183/2020/projects/terratales/assets/hotel/images/atmantan4.jpg');">
                      
                        </li>
                        <li style="background-image:url('http://122.176.21.183/2020/projects/terratales/assets/hotel/images/atmantan5.jpg');">
                        
                        </li> -->
                    </ul>

                    <div class="nav">
                        <div class="bullets">

                        <?php foreach ($hotelDetail['hotelSliderImages']  as $key => $hotelSliderImage) { ?>    
                            <div class="active">
                                <span class="line"></span>
                                <img src="<?php echo base_url('uploads/hotel/'); ?><?php echo $hotelSliderImage['hotel_image'];?>" alt="">
                            </div>
                        <?php } ?>

                            <!-- <div>
                                <span class="line"></span>
                                <img src="assets/images/atmantan2.jpg" alt="">
                            </div>

                            <div>
                                <span class="line"></span>
                                <img src="assets/images/atmantan3.jpg" alt="">
                            </div>

                            <div>
                                <span class="line"></span>
                                <img src="assets/images/atmantan4.jpg" alt="">
                            </div>

                            <div>
                                <span class="line"></span>
                                <img src="assets/images/atmantan5.jpg" alt="">
                            </div> -->

                        </div>
                    </div>

                </main>
                        <!--</div>-->
                        <!--<div class="column one-third last">
                            <p style="text-align: left;">Pune was formerly known as Poona. After Mumbai, it is considered as the second largest city of Maharashtra. It is also referred to as the cultural capital of Maharashtra. There are a number of well-known educational institutes present in this city due to which it is also known as the Oxford of the East. Pune also attracts many tourists due to its natural beauty and popular resorts present.</p>
                        </div>-->
                    </div>
                    <div class="row full mt-6">
                        <div class="row three-fourth" style="text-align:left">
                            <?php echo $hotelDetail['hotelDetails']['Overview']; ?>

                            <span class="divider40"></span>
                            <?php //echo "<pre>"; print_r($hotelDetail['hotelFacilities']); ?>
                            <div class="row space">
                               <!-- <div class="column one-half">-->
                                    <!--<main style="height:auto;">
                                        <div class="row space full">
                                            <h3 style="text-transform: capitalize;text-align:left;margin-bottom:0px;">Property Highlights</h3>
                                            <p style="font-weight: 600;margin-bottom: 5px;text-align:left;">Main Amenities</p>
                                            <div class="column one-half">
                                                <div class="container">
                                                    <section id="posts">
                                                        <article class="wrapper post one">

                                                            
                                                                <ul class="property" style="margin-bottom: 0px;">
                                                                <?php //foreach ($hotelDetail['hotelFacilities'] as $key => $facilitiesValue) { ?>
                                                                    <li><img src="<?php //echo base_url('uploads/facilities/') ;?><?php //echo $facilitiesValue['Images']; ?>" class="property-hl1"><?php //echo $facilitiesValue['Title']; ?></li>
                                                                    <!-- <li><img src="<?php //echo base_url('assets/hotel/images/swimmer.png');?>" class="property-hl1">Pool</li>
                                                                    <li><i class="fa fa-coffee property-hl"></i>Free breakfast</li>
                                                                    <li><i class="fa fa-suitcase property-hl"></i>Business Centre with Internet Access</li>
                                                                    <li><img src="assets/images/parking.png" class="property-hl1">Parking</li> -->
                                                                    <?php //} ?>
                                                                <!--</ul>
                                                          
                                                             <!-- <ul class="hide show-this-on-click property">
                                                                <li><img src="assets/images/swimmer.png" class="property-hl1">Hot bath</li>
                                                                <li><img src="assets/images/swimmer.png" class="property-hl1">Heated pool</li>
                                                                <li><img src="assets/images/fitness.png" class="property-hl1">Fitness classes</li>
                                                                <li><i class="fa fa-cutlery property-hl"></i>Restaurant</li>
                                                                <li><i class="fa fa-coffee property-hl"></i>Breakfast buffet</li>
                                                                <li><img src="assets/images/meeting.png" class="property-hl1">Meeting rooms</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Couples massage</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Foot massage</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Head massage</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Steam room</li>
                                                                <li><img src="assets/images/baggage.png" class="property-hl1">Baggage storage</li>
                                                                <li><img src="assets/images/non-smoking.png" class="property-hl1">Non-smoking hotel</li>
                                                                <li><img src="assets/images/dry-cleaner.png" class="property-hl1">Dry cleaning</li>
                                                                <li><img src="assets/images/dry-cleaner.png" class="property-hl1">Ironing service</li>
                                                            </ul> -->
                                                       <!-- </article>
                                                    </section>
                                                </div>
                                            </div>
                                            <div class="column one-half last">
                                                <div class="container">
                                                    <section id="posts">
                                                        <article class="wrapper post one">
                                                            <!-- <ul class="property" style="margin-bottom: 0px;">
                                                                <li><i class="fa fa-wifi property-hl"></i>Free High Speed Internet (WiFi)</li>
                                                                <li><img src="assets/images/fitness.png" class="property-hl1">Fitness Centre with Gym / Workout Room</li>
                                                                <li><i class="fa fa-plane property-hl"></i>Airport transportation</li>
                                                                <li><img src="assets/images/meeting.png" class="property-hl1">Conference facilities</li>
                                                                <li><i class="fa fa-wifi property-hl"></i>Wifi</li>
                                                                
                                                            </ul>
                                                            <div class="readmore">
                                                              <a href="#" data-article="one">Read more </a><span>&gt;</span>
                                                            </div>
                                                             <ul class="hide show-this-on-click property">
                                                                <li><img src="assets/images/swimmer.png" class="property-hl1">Indoor pool</li>
                                                                <li><img src="assets/images/fitness.png" class="property-hl1">Fitness / spa changing rooms</li>
                                                                <li><img src="assets/images/fitness.png" class="property-hl1">Sauna</li>
                                                                <li><i class="fa fa-coffee property-hl"></i>Breakfast available</li>
                                                                <li><img src="assets/images/meeting.png" class="property-hl1">Banquet room</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Spa</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Facial treatments</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Full body massage</li>
                                                                <li><img src="assets/images/spa.png" class="property-hl1">Massage</li>
                                                                <li><i class="fa fa-suitcase property-hl"></i>24-hour security</li>
                                                                <li><img src="assets/images/baggage.png" class="property-hl1">Concierge</li>
                                                                <li><img src="assets/images/baggage.png" class="property-hl1">24-hour front desk</li>
                                                                <li><img src="assets/images/dry-cleaner.png" class="property-hl1">Laundry service</li>
                                                            </ul> -->
                                                          <!--  <div class="readless hide">
                                                              <a href="#" data-article='one'>Read less &gt;</a>
                                                            </div>
                                                        </article>
                                                    </section>
                                                </div>
                                            </div>
                                        </div>
                                    </main>-->


                                    <main style="height:auto;">
                                        <div class="row space full">
                                           <h2 class="mb-1" style="text-align: left;color:#b33207;text-transform: capitalize;">Facilities/ Amenities</h2> 
                                             <?php echo $hotelDetail['hotelDetails']['facilities_amenities']; ?>
                                           <h2 class="mb-1" style="text-align: left;color:#b33207;text-transform: capitalize;">Activities</h2> 
                                           <?php echo $hotelDetail['hotelDetails']['activities']; ?>
                                        </div>
                                    </main>


                                   <main style="height: auto">
								   <?php // echo  count($hotelDetail['hotelHotelsImages']);
											if(count($hotelDetail['hotelHotelsImages']) > 0)
											{
								   ?>
                                    <h2 class="mb-1" style="text-align: left;color:#b33207;text-transform: capitalize;">Photo Gallery</h2>
                                        <div class="gallery grid four-columns">
                                            <div class="wrapper">
                                          
                                            <?php foreach ($hotelDetail['hotelHotelsImages'] as $key => $hotelMoreImage) { ?>
                                                <figure>
                                                    <a href="<?php echo base_url('uploads/gallary/'); ?><?php echo $hotelMoreImage['photo']; ?>">
                                                        <img src="<?php echo base_url('uploads/gallary/'); ?><?php echo $hotelMoreImage['photo']; ?>" alt="">
                                                    </a>
                                                </figure>
                                            <?php } ?>

                                                <!--												                                        
                                                <figure>
                                                    <a href="assets/images/gallery9.jpg">
                                                        <img src="assets/images/gallery9.jpg" alt="">
                                                    </a>
                                                </figure>
												-->
                                                
                                            </div>
                                        </div>
										<?php } ?>
										
                                    </main>


                                    <main class="mt-3" style="height:auto;">
                                        <div class="row space full">
                                           <h2 class="mb-1" style="text-align: left;color:#b33207;text-transform: capitalize;">Access to the Resort or Property</h2> 
                                           <?php echo $hotelDetail['hotelDetails']['hotel_property']; ?>
                                        </div>
                                    </main>


                                    <div class="row space">
                                        <h2 class="mb-1" style="text-align: left;color:#b33207;text-transform: capitalize;">Video Presentation</h2>
                               <!-- <div class="column one-half">-->
                                    <main style="height:auto;">
                                        <div class="row space full">
                                            <!--<div class="column one-half">-->
                                                <iframe width="800" height="315" src=" <?php echo $hotelDetail['hotelDetails']['youtube_video']; ?>" allowfullscreen > </iframe>
                                            <!--</div>
                                            <div class="column one-half last">

                                            </div>-->
                                        </div>
                                    </main>
                                </div>

                                
                            </div>

                        </div>
                    </div>
                </div>
            </div>
            <div class="column one-fourth">
                <form class="contact-form" method="post" action="https://www.codesymbol.com/templates/uno/demo/light/page-contact.html" style="padding: 22px;background: #fff;border: 1px solid rgba(215, 215, 215, 0.5);/*background: #e8e8e8;*/">
                    <img src="<?php echo base_url('assets/hotel/images/icon-logo.png');?>" style="display: block;margin-left: auto;margin-right:auto;">
                    <h4 style="text-transform: capitalize;color:#717070;">Drop us your query</h4>
                    <input type="text" name="user_name" placeholder="Name" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="Email" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="number" name="user_name" placeholder="Phone No." style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="Departure Date" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="No. of Person" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom:  15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <textarea style="border: 1px solid #ccc;font-family: inherit;">Message</textarea>
                  
                    <input type="submit" name="submit" value="Book Now">
                </form>

                <div class="similar__rooms">
                    <p class="subheading">Similar Properties</p>
                    <ul class="similar-rooms__list">
                        <?php foreach ($hotelDetail['hotelSimilarHotels'] as $key => $hotelSmiliar) { ?>
                        
                        <li class="list__item">
                            <a href="#">
                                <figure class="list_item__body">
                                    <img src="<?php echo base_url('uploads/hotel/'); ?><?php echo $hotelSmiliar['SmallImage']; ?>" class="img-responsive" alt="...">
                                    <figcaption style="position: relative;display: flex;width: 97%;padding: 5px;box-shadow: 2px 2px 5px #e6e6e6;border: 1px solid #efefef;">
                                        <h3><?php echo $hotelSmiliar['HotelName']; ?></h3>                                       
                                    </figcaption>
                                </figure> 
                            </a>
                        </li> 
                        <?php } ?>
                       
                    </ul> <!-- .similar-rooms__list -->
                </div>
            </div>
        </div>
    </main>

    <!-- Begin Footer -->
    <?php include('includes/footer.php');?>
    <!-- End Footer -->

    <!-- Begin JavaScript -->
    <?php include('includes/js.php');?>
    <!-- End JavaScript --> 

</body>
</html>