<?php // echo "<pre>";  print_r($ourteam_hotel); die; ?>
<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
<meta charset="utf-8">
<title>Our Team</title>
<!-- Begin Meta Tags -->
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="description" content=""/>
<meta name="keywords" content=""/>
<meta name="author" content=""/>

<!-- Begin Stylesheets -->
<?php include('includes/css.php');?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css" integrity="sha512-SfTiTlX6kk+qitfevl/7LibUOeJWlt9rbyDn92a1DqWOw9vWG2MFoays0sgObmWazO5BQPiFucnnEAjpAB+/Sw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<!-- End Stylesheets -->
</head>
<!-- End Head -->

<!-- Begin Body -->
<body class="fullscreen">

    <!-- Begin Loader -->
    <div class="preloader">
        <p>TERRATALES</p>
        <span class="circle"></span>
    </div>
    <!-- End Loader -->

    <!-- Begin Header -->
		<?php include('includes/header.php');?>
    <!-- End Header -->
   
    <main style="margin-left: -50px;width: 109%;height: auto">
        <img src="<?php echo base_url(); ?>uploads/hotel/hotel-team-banner.jpg" style="width: 100%;">
        <h2 class="mb-1" style="text-align: center;color:#b33207;position: absolute;bottom: 10px;background: #ffffffb8;padding: 5px 30px;">Team</h2>
    </main>

    <main class="mt-2" style="height:auto;">
        <div class="row space full">
		<?php
			if(count($ourteam_hotel) > 0) {
		foreach($ourteam_hotel as $media_row) { ?>

            <div class="column one-fourth">
                <div class="textOverImageContainer">
              <a href="#" class="textOverImage" style="background-image:url(<?php echo base_url(); ?>uploads/staff/<?php  echo $media_row['member_photo']; ?>" data-title="<?php echo $media_row['member_name']; ?>" data-text="<?php echo strip_tags($media_row['member_info']); ?>">
                    </a>
                </div>
            </div>
			<?php } } ?>
		<!--
            <div class="column one-fourth">
                <div class="textOverImageContainer">
                    <a href="#" class="textOverImage" style="background-image:url(http://122.176.21.183/2020/projects/terratales/uploads/staff/madhulika_img.jpg)" data-title="Madhulika Chaudhry" data-text="A Management graduate with specialisation in Marketing, she has almost 20 years of experience in creative designing of marketing & advertising collateral and is well versed with the digital advertising and marketing. She is humble, down to earth human being with sound professional & creative knowledge.">
                    </a>
                </div>
            </div>

            <div class="column one-fourth">
                <div class="textOverImageContainer">
                    <a href="#" class="textOverImage" style="background-image:url(http://122.176.21.183/2020/projects/terratales/uploads/staff/veenit_img.jpg)" data-title="Vineet Mani" data-text="Vineet Mani simply inhales and exhales fresh words and expressions and believes that effective communication is the key to engage, involve and inspire. He handles the larger projects of Terra Tales with effective communication and complete devotion. He has his own enterprise, ToHeartsThroughWords, through which he assists some selected entities operating in sustainability, conservation and Environment which are at the core of his heart.">
                    </a>
                </div>
            </div>
			
			-->
		
		<!--<?php
			//if(count($ourteam_hotel) > 0) {
		//foreach($ourteam_hotel as $media_row) { ?>
           
			<div class="column one-fourth">
                <img src="<?php //echo base_url(); ?>uploads/staff/<?php  //echo $media_row['member_photo']; ?>" style="width: auto;border-radius:8px;display: block;margin-left: auto;margin-right: auto;">
                <h5><?php //echo $media_row['member_name']; ?></h5>
                <ul style="text-align:center;display: flex;align-items: center;justify-content: center;">
                    <li style="list-style:none;"><i class="fa fa-linkedin-square" aria-hidden="true" style="font-size: 22px;color: #808080;margin-right: 10px;"></i></li>
                    <li style="list-style:none;"><i class="fa fa-instagram" aria-hidden="true" style="font-size: 22px;color: #808080;"></i></li>
                </ul>
            </div>
			<?php //} } ?>-->
						
            <div class="column one-fourth">
                <form class="contact-form" method="post" action="https://www.codesymbol.com/templates/uno/demo/light/page-contact.html" style="padding: 22px;background: #fff;border: 1px solid rgba(215, 215, 215, 0.5);/*background: #e8e8e8;*/">
                    <div style="display: flex;align-items: center;justify-content: center;padding-bottom: 20px;">
                        <img src="<?php echo base_url(); ?>uploads/hotel/icon-logos.png" style="/*display: block;margin-left: auto;margin-right:auto;*/">
                        <h4 style="text-transform: capitalize;color:#717070;">Quick Enquiry</h4>
                    </div>
                    <input type="text" name="user_name" placeholder="Name" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="Email" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="number" name="user_name" placeholder="Phone No." style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <!--<input type="text" name="user_name" placeholder="Departure Date" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <textarea style="border: 1px solid #ccc;font-family: inherit;">Message</textarea>-->
                    <input type="submit" name="submit" value="Book Now">
                </form>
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