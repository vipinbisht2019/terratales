<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
<meta charset="utf-8">
<title>Services</title>
<!-- Begin Meta Tags -->
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="description" content=""/>
<meta name="keywords" content=""/>
<meta name="author" content=""/>

<!-- Begin Stylesheets -->
<?php include('includes/css.php');?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- End Stylesheets -->
    <style>
        main h2{ text-align: justify;text-align: left;color: #b33207;text-transform: capitalize;font-family: poppins,sans-serif;font-weight: inherit; }
        main p{ text-align: justify }
        main img{border-radius: 8px;}
        .row.space .column {
            margin: 0 2% 0px 0;
        }
    </style>
</head>

<!-- Begin Body -->
<body class="fullscreen">

    <!-- Begin Loader -->
    <!--<div class="preloader">
        <p>TERRATALES</p>
        <span class="circle"></span>
    </div>-->
    <!-- End Loader -->

    <!-- Begin Header -->
		<?php include('includes/header.php');?>
    <!-- End Header -->

    <main style="margin-left: -50px;width: 109%;height: auto">
        <img src="<?php echo base_url(); ?>uploads/hotel/hotel-team-banner.jpg" style="width: 100%;">
        <h2 class="mb-1" style="text-align: center;color:#b33207;position: absolute;bottom: 10px;background: #ffffffb8;padding: 5px 30px;">Sevices Terratales</h2>
    </main>

    <main class="mt-2" style="height:auto;">	
		<?php //echo $services_hotel[0]['page_description']; ?>	

        <div class="row space full" style="padding: 10px;border: 1px solid #ddd;border-radius: 8px;box-shadow: 0px 0px 20px #ddd;">
            <div class="column one-half">
                <h2>B2B Sales:</h2>
                <div class="column mcb-column one column_column  column-margin-">
                    <div class="column_attr clearfix">
                        <p>Terra tales has developed an extensive network of travel partnerships across the industry. We leverage our connections to spread awareness and generate interest in tourists for properties. Our fellowships include all the top inbound tour operators, domestic travel agencies, online travel agencies, Destination Management Companies (DMCs), travel consolidators, corporate travel planners, and Professional Conference Organizers. Our Key Services Include:</p>
                        <ul>
                            <li>Direct sales and marketing to travel partners with marketing collateral i.e. e-brochures, news letters and fact sheets of the property.</li>
                            <li>Travel agent education programs and familiarization trips</li>
                            <li>Travel marts and exhibitions</li>
                            <li>Room pricing advisory</li>
                            <li>Travel reservation management</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/b2b.jpg')?>" alt="">
            </div>
        </div>

        <div class="row space full" style="padding: 10px;border: 1px solid #ddd;border-radius: 8px;box-shadow: 0px 0px 20px #ddd;">
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/digital-marketing.jpg')?>" alt="">
            </div>
            <div class="column one-half">
                <div class="column mcb-column one column_column  column-margin-">
                    <div class="column_attr clearfix">
                        <h2>Digital Marketing</h2>
                        <p>Marketing and Direct-to-consumer engagement. Our marketing plan seeks to build on the hotel&rsquo;s premium positioning and communicate its unique values, amenities, and facilities effectively to the target audience. It helps to create the necessary marketing &rsquo;pull&rsquo;. Our key services include:</p>
                        <ul>
                            <li>Search Engine Marketing campaigns from time to time</li>
                            <li>Email campaigns highlighting specific news or time sensitive offers.</li>
                            <li>Database marketing by direct mailers to targeted audiences e.g., Premium club members, corporate decision makers etc.</li>
                            <li>Social media engagement planning and consumer advocacy programs</li>
                        </ul>
                    </div>
                </div>
            </div>
            
        </div>

        <div class="row space full" style="padding: 10px;border: 1px solid #ddd;border-radius: 8px;box-shadow: 0px 0px 20px #ddd;">
            <div class="column one-half">
                <div class="column mcb-column one column_column  column-margin-">
                    <div class="column_attr clearfix">
                        <h2>Media &amp; Story Placement</h2>
                        We work with relevant trade and lifestyle media for
                        <ul>
                            <li>Press releases</li>
                            <li>Story coverage</li>
                            <li>Media familiarisation trips</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/press-release.jpg')?>" alt="">
            </div>
        </div>

        <div class="row space full" style="padding: 10px;border: 1px solid #ddd;border-radius: 8px;box-shadow: 0px 0px 20px #ddd;">
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/tradefair.jpg')?>" alt="">
            </div>
            <div class="column one-half">
                <div class="column mcb-column one column_column  column-margin-">
                    <div class="column_attr clearfix">
                        <h2>Travel Shows&nbsp;&nbsp;</h2>
                        <p>We participate in exhibitions and travel trade fair (Domestic and International both) to reinforce the hotel visibility in the travel community and explore new opportunities.</p>
                    </div>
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