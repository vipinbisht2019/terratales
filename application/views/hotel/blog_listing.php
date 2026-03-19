<?php //echo "<pre>"; print_r($resorts_lodges); die; 
    //echo "<pre>"; print_r($slider_hotel); die;
?>
<!DOCTYPE HTML>
<html lang="en-US" class="fullscreen">
<head>
<meta charset="utf-8">
<title>Terratales</title>
<!-- Begin Meta Tags -->
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
<meta name="description" content=""/>
<meta name="keywords" content=""/>
<meta name="author" content=""/>

<!-- Begin Stylesheets -->
<?php include('includes/css.php');?>
<!-- End Stylesheets -->
<style>
    ul{ vertical-align: text-top; }
</style>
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

    <main class="page blog extra-padding mt-1" style="height: auto;">
        <div class="inner-container">

            <h1 class="page-header" style="margin-bottom: 10px;">Good Reads</h1>

            <div class="posts">
                
                <article>
                    <figure>
                        <a href="<?php echo base_url('hotel/blog')?>">
                            <img src="<?php echo base_url('assets/hotel/images/f1.jpg')?>" alt="">
                        </a>
                    </figure>

                    <h2><a href="<?php echo base_url('hotel/blog')?>">If I can see it, I can shoot it</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="<?php echo base_url('hotel/blog')?>">Read more <span>></span></a>

                </article>
                
                <article>
                    <figure>
                        <a href="<?php echo base_url('hotel/blog')?>">
                            <img src="<?php echo base_url('assets/hotel/images/f2.jpg')?>" alt="">
                        </a>
                    </figure>

                    <h2><a href="<?php echo base_url('hotel/blog')?>">Tips for an effective photoshoot</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="<?php echo base_url('hotel/blog')?>">Read more <span>></span></a>

                </article>

                <article>
                    <figure>
                        <a href="<?php echo base_url('hotel/blog')?>">
                            <img src="<?php echo base_url('assets/hotel/images/f3.jpg')?>" alt="">
                        </a>
                    </figure>

                    <h2><a href="<?php echo base_url('hotel/blog')?>">How not to smash your lens and knees</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="<?php echo base_url('hotel/blog')?>">Read more <span>></span></a>

                </article>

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