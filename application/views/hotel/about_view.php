<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
<meta charset="utf-8">
<title>About Terratales</title>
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
        <img src="<?php echo base_url(); ?>assets/images/<?php echo $about_hotel[0]['header_image']; ?>	" style="width: 100%;">
        <h2 class="mb-1" style="text-align: center;color:#b33207;position: absolute;bottom: 10px;background: #ffffffb8;padding: 5px 30px;">About Terratales</h2>
    </main>

    <main class="mt-2" style="height:auto;">	
		<?php echo $about_hotel[0]['page_description']; ?>			
    </main>

	<!-- Begin Footer -->
    <?php include('includes/footer.php');?>
    <!-- End Footer -->

    <!-- Begin JavaScript -->
   <?php include('includes/js.php');?>
    <!-- End JavaScript -->
	   
</body>
</html>