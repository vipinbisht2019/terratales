<?php // echo "<pre>"; print_r($blog_hotel); die; ?>

<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
<meta charset="utf-8">
<title>Blog</title>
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
        <img src="<?php echo base_url(); ?>uploads/menu/<?php echo $blog_hotel[0]['header_image']; ?>" style="width: 100%;">
        <h2 class="mb-1" style="text-align: center;color:#b33207;position: absolute;bottom: 10px;background: #ffffffb8;padding: 5px 30px;">Blog Terratales</h2>
    </main>

    <main class="mt-2" style="height:auto;">	
		<?php //echo $blog_hotel[0]['page_description']; ?>			
    </main>


    <main class="mt-2" style="height:auto;">
        <div class="row space full">
            <div class="column one-half">
                <div class="content">
                    <div class="row space full">
                    </div>
                    <div class="row full">
                        <div class="row three-fourth">
                            <p style="text-align: left;">Overtourism held its unlucky head high all of last year, as several tourist spots temporarily closed down or imposed restrictions. To avoid such pressures on local populations in India—especially Himalayan settlements—an organization called GreenPeople is working to rejig old ways of sustenance. Focusing on grassroots travel that gets your hands dirty, GreenPeople engages in bee farming, harvesting vegetables, building using traditional architecture, and goat rearing</p>
                            <p style="text-align: justify;">Out of all these initiatives, their ‘Bakri Swayamvar’ event is what grabs most eyeballs. And this symbolic event goes much deeper than just being an intriguing headline.</p>
                            <p style="text-align: justify;">Several villages in Uttarakhand are in areas that are infertile or unirrigated, making livestock the most viable option to keep local economies running. Goats far outnumber sheep, with most owners being marginalized farmers who let the animals graze and roam free. While this provides postcard-perfect vistas for the odd backpacker passing through, there’s not much systematic growth here in terms of broadening gene pools. There’s also not enough awareness of healthy breeding practices. GreenPeople, thus, will be holding the third edition of what they call ‘Bakri Swayamvar’ on April 13, 2020. Now their signature event, it helps boost genetic diversity for goat populations in the area and educates farmers about a higher grade of livestock rearing.</p>
                            <span class="divider20"></span>

                            <span class="divider40"></span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/bakri.jpg');?>" style="width:auto;border-radius:8px;box-shadow:0px 0px 20px #ddd;display:block;margin-left:auto;margin-right:auto;">
               <!-- <form class="contact-form" method="post" action="" style="padding: 22px;background: #fff;border: 1px solid rgba(215, 215, 215, 0.5);/*background: #e8e8e8;*/">
                    <img src="<?php //echo base_url('assets/hotel/images/icon-logo.png');?>" style="display: block;margin-left: auto;margin-right:auto;">
                    <h4 style="text-transform: capitalize;color:#717070;">Drop us your query</h4>
                    <input type="text" name="user_name" placeholder="Name" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="Email" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="number" name="user_name" placeholder="Phone No." style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="Departure Date" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom: 15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <input type="text" name="user_name" placeholder="No. of Person" style="display: block;width: 100%;background: none;padding: 7px;margin-bottom:  15px;font-size: 13px;border: 1px solid #ccc;font-family: inherit;">
                    <textarea style="border: 1px solid #ccc;font-family: inherit;">Message</textarea>
                    <input type="submit" name="submit" value="Book Now">
                </form>-->
            </div>
        </div>
        <div class="row space full">
            <div class="column one-half">
                <img src="<?php echo base_url('assets/hotel/images/bakri.jpg');?>" style="width:auto;border-radius:8px;box-shadow:0px 0px 20px #ddd;display:block;margin-left:auto;margin-right:auto;">
            </div>
            <div class="column one-half">
                <div class="content">
                    <div class="row space full">
                    </div>
                    <div class="row full">
                        <div class="row three-fourth">
                            <p style="text-align: justify;">Remember your middle school science lessons? How about a bit of history? Adaptation and evolution are necessary steps for any species to flourish. This resilience-building in species—be it human or bovine—is what helps them last generations without defects. At the ‘swayamvar’, female goats will be allowed to pick male bucks of their choice. This random selection will lead to gene pool improvisation, and thus long-term patterns of positive traits in future generations in the area. If only Europe’s Habsburg family—infamous for inbreeding—had followed the same idea. Their centuries worth of royal intermarriage caused a severe lack in genomic diversity, leading to genetic disorders that eventually ended their powerful legacy.</p>
                            <p style="text-align: justify;">The Bakri Swayamvar is a simple, scientifically-backed idea dedicated to local patterns of production, and GreenPeople’s efforts to elevate indigenous Indians won them the Indian Responsible Tourism Awards (IRTA) in 2019. Their work has been part of many case studies, with researchers and travelers opting for curious visits. The fun names of each ‘bride’ sure help.</p>
                            <span class="divider20"></span>

                            <span class="divider40"></span>
                        </div>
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