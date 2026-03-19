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
    
    <!--<a class="wordpress-button" href="https://themeforest.net/item/uno-creative-photography-wordpress-theme/11898558"><span class="wordpress-button-border"></span><span class="icon icons-wordpress"></span><span class="text">Get WordPress Theme</span></a>-->

    <!-- Begin Main -->

    <main style="margin-left: -50px;margin-right: 0px;width: 109%;">
        <div class="flexslider full">

            <ul class="slides">
			<?php 
                // echo "<pre>"; print_r($slider_hotel); 
				if(count($slider_hotel) > 0) {
					foreach($slider_hotel as $slider_hotel_row) { ?>
                
				<li style="background-image:url('<?php echo base_url(); ?>uploads/sLiders/<?php echo $slider_hotel_row['Images']; ?>');">
                    <!--<span class="image-caption">Image 1 Caption</span>-->
                </li>
				
			<?php } }  ?>
				
            <!--   <li style="background-image:url('assets/hotel/images/f14.jpg');">
                   
                </li>
                <li style="background-image:url('assets/hotel/images/f15.jpg');">
                 
                </li>
                <li style="background-image:url('assets/hotel/images/f16.jpg');">
                   
                </li>
                <li style="background-image:url('assets/hotel/images/f4.jpg');">
                 
                </li>
			-->
            </ul>

            <div class="nav">
                <span class="prev"></span>
                <span class="next"></span>
            </div>
            
        </div>
    </main>
    
    <main class="mt-5" style="height:auto;">
        <div class="row space full">
            <div class="column one-half">
                <p style="font-weight: 600;margin-bottom: 5px;">Welcome to Terratales</p>
                <h1>Hotel Marketing <br>Company</h1>
                
            </div>
            <div class="column one-half last">
                <p>Responsible Tourism is not simply a buzzword, but demands attention of each stakeholder, direct and indirect. It is a serious and ongoing affair. Our intent is to turn every partner, every traveler and tourist sincerely responsible towards the conservation of the environment and its offerings which includes human race as well. Terra Tales has taken concrete steps in order to strengthen the ethos of sustainability at its level and the contribution continues.</p>
                <!--<img src="images/f14.jpg" alt="">-->
            </div>
        </div>
    </main>

    <h5 class="mt-5" style="font-weight: 600;text-transform: capitalize;margin-bottom: 0;"><em>Representation by Terratales</em></h5>
    <h2 class="page-header">Resorts & Lodges</h2>


    <p class="mt-2">The name “Terra Tales” signifies our company’s primary object of promoting unexplored experiences and earthen stories unfolding the description of beautiful locations and ethos of our resorts and lodges created by the ardent owners.</p>

    <main>
	<?php  //echo "<pre>"; print_r($resorts_lodges); ?>

        <div class="portfolio horizontal-slider centered mt-2">
            <div class="swiper-container" id="swiper-centered-1">
                <div class="swiper-wrapper">

					<?php 
                   // echo "<pre>"; print_r($resorts_lodges); 
					if(count($resorts_lodges) > 0) {
					foreach($resorts_lodges as $key => $resorts_lodges_row) { ?>
                    <article class="swiper-slide">

                        <figure>
                            <img src="<?php echo base_url(); ?>uploads/hotel/<?php echo $resorts_lodges_row['HeaderImage']; ?>" alt="">
                        </figure>
                        <?php 

                          $hotelName = str_replace(' ','-',$resorts_lodges_row['HotelName']); 


                            
                        ?>
                        <a href="<?php echo base_url('hotel/hoteldetail/'); ?><?php echo $hotelName; ?>" class="overlay">
                            <h2 class="title"><?php echo $resorts_lodges_row['HotelName']; ?></h2>

						<!--	<span class="categories">
                                <span>Architecture</span>
                            </span> -->
                        </a>

                    </article>
					<?php } } ?>

                <!--    <article class="swiper-slide">

                        <figure>
                            <img src="assets/hotel/images/h2.jpg" alt="">
                        </figure>

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">Central Paris</h2>

                            <span class="categories">
                                <span>Street</span>, 
                                <span>People</span>
                            </span>
                        </a>

                    </article>
					-->			

                </div>
            </div>
        </div>

    </main>

    <h2 class="page-header mt-5">Luxury Home Stays</h2>

    <p>Our way of functioning has ascribed us as the best Hotel Marketing Company in Delhi and in India. We are actively working in the fields of Eco-Tourism, Agro-Tourism and Rural Tourism.</p>

    <main>

        <div class="portfolio horizontal-slider scroll mt-2">
            <div class="articles-wrapper">
                 
                <?php foreach ($luxury_home_stays as $key => $luxuryvalue) { ?>
                 
                <article>

                    <figure>
                        <img src="<?php echo base_url(); ?>uploads/hotel/<?php echo $luxuryvalue['HeaderImage']; ?>" alt="">
                    </figure>
                    <?php 

                        $hotelName = str_replace(' ','-',$luxuryvalue['HotelName']); 
                    
                    ?>
                    <a href="<?php echo base_url('hotel/hoteldetail/'); ?><?php echo $hotelName; ?>" class="overlay">
                        <h2 class="title"><?php echo $luxuryvalue['HotelName']; ?></h2>

                        <!-- <span class="categories">
                            <span>Architecture</span>
                        </span> -->
                    </a>

                </article>

                <?php } ?>

                <!-- <article>

                    <figure>
                        <img src="assets/hotel/images/h2.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">Central Paris</h2>

                        <span class="categories">
                            <span>Street</span>, 
                            <span>People</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h3.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">The Train</h2>

                        <span class="categories">
                            <span>Outdoors</span>, 
                            <span>Dark</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h4.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">Batu Caves</h2>

                        <span class="categories">
                            <span>Exploration</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h5.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">London</h2>

                        <span class="categories">
                            <span>Outdoors</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h6.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">Nevada Deserts</h2>

                        <span class="categories">
                            <span>Hiking</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h7.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">The Giants</h2>

                        <span class="categories">
                            <span>Africa</span>, 
                            <span>Animals</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h8.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">Hidden Islands</h2>

                        <span class="categories">
                            <span>Adventure</span>, 
                            <span>Bali</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h9.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">Lovely Creatures</h2>

                        <span class="categories">
                            <span>Africa</span>, 
                            <span>Animals</span>
                        </span>
                    </a>

                </article>

                <article>

                    <figure>
                        <img src="assets/hotel/images/h10.jpg" alt="">
                    </figure>

                    <a href="portfolio-single1.html" class="overlay">
                        <h2 class="title">The Herd</h2>

                        <span class="categories">
                            <span>Africa</span>, 
                            <span>Animals</span>
                        </span>
                    </a>

                </article> -->

            </div>
        </div>

    </main>
    <!-- End Main -->

    <!--<main>

        <div class="portfolio horizontal-slider full">
            <div class="swiper-container swiper-container-initialized swiper-container-horizontal" id="swiper-full-1" style="cursor: grab;">
                <div class="swiper-wrapper" id="swiper-wrapper-4cf1ead3cb9fda6e" aria-live="polite" style="transition: all 0ms ease 0s; transform: translate3d(-6330px, 0px, 0px);">

                    <article class="swiper-slide" style="background-image: url(&quot;images/f1.jpg&quot;); width: 1266px;" role="group" aria-label="1 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">The Mountain</h2>

                            <span class="categories">
                                <span>Travel</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide active" style="background-image: url(&quot;images/f2.jpg&quot;); width: 1266px;" role="group" aria-label="2 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">The Great Canyons</h2>

                            <span class="categories">
                                <span>Travel</span>, 
                                <span>Outdoors</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide" style="background-image: url(&quot;images/f4.jpg&quot;); width: 1266px;" role="group" aria-label="3 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">The Caves</h2>

                            <span class="categories">
                                <span>Exploration</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide" style="background-image: url(&quot;images/f5.jpg&quot;); width: 1266px;" role="group" aria-label="4 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">City Life</h2>

                            <span class="categories">
                                <span>Outdoors</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide swiper-slide-prev" style="background-image: url(&quot;images/f6.jpg&quot;); width: 1266px;" role="group" aria-label="5 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">The Beach</h2>

                            <span class="categories">
                                <span>Hiking</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide swiper-slide-active" style="background-image: url(&quot;images/f7.jpg&quot;); width: 1266px;" role="group" aria-label="6 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">Hidden Paths</h2>

                            <span class="categories">
                                <span>Exploration</span>
                            </span>
                        </a>

                    </article>

                    <article class="swiper-slide swiper-slide-next" style="background-image: url(&quot;images/f8.jpg&quot;); width: 1266px;" role="group" aria-label="7 / 7">

                        <a href="portfolio-single1.html" class="overlay">
                            <h2 class="title">The Giants</h2>

                            <span class="categories">
                                <span>Adventure</span>, 
                                <span>Bali</span>
                            </span>
                        </a>

                    </article>

                </div>
            <span class="swiper-notification" aria-live="assertive" aria-atomic="true"></span></div>
        </div>

    </main>-->

    <main style="/*width: 100%;height: calc(80vh - 200px);*/">
        <div class="flexslider full">
            <h2 class="page-header mt-5">Testimonials</h2>
            <ul class="slides" style="width: 80%;margin-left: auto;margin-right: auto;text-align: center;">
                <li>
                    <span class="image-caption">The sincerity, devotion and customized solutions by highly energetic and enthusiastic Terra Tales team make me enjoy working with them. They do not carry out what we suggest. Instead, they come up with effective and feasible marketing solutions and give due consideration to our points as well. Ms Chaudhry, the Founder of Terra Tales is ever-prepared to answer the ‘Why’ and ‘How’ for every activity undertaken. We have witnessed significant improvement in qualitative and quantitative terms and we are elated about it.
                        
                    </span>
                    <p>Ravi Malhotra<span>The Terraces Kanatal</span></p>
                </li>
                <li>
                    <span class="image-caption">Not every Marketing Partner has bandwidth, vision, rock-solid approach and the right attitude to promote a concept like Atmantan as it serves the niche segment that wishes to embark on a journey of getting deeply familiarized with soul, mind and body. Not many can understand the deep foundations behind a notion like Atmantan and reach out to those who do is always challenging. Terra Tales joined hands and its team dived deep into the concept to understand every single aspect of it and now spreading the word on the most suitable platforms and through apt channels where the density of the enlightened ones or those who crave to get enlightened is high. They are doing a fantastic job in a highly sincere and focused manner.  Keep going great guns, team!
                        
                    </span>
                    <p>Nikhil Kapur<span>Atmantan Wellness Resort</span></p>
                </li>
                <li>
                    <span class="image-caption">Terra Tales endorses some selected properties and the beauty is that they do not follow a standard approach to promote every property. They have bespoke solutions for every property and to them, each client is equally important. I have never experienced any kind of hassles or difficulty working with Terra Tales. They are constantly and silently working with the sole objective of bringing out the best outcomes. This dedication and focus of theirs is bearing fruits and we have a long way to go with this exciting team headed by Ms Gita Chaudhry Thank you, Terra Tales.
                        
                    </span>
                    <p>Karan Grewal<span>Norwood Green</span></p>
                </li>
                <li>
                    <span class="image-caption">Terra Tales has a highly realistic approach and the team maintains transparency during all the times. They suggest what is best and highly cost-effective. Their flexible approach and deep understanding of the markets come very handily in crafting and wonderfully executing great strategies to promote the property. Great results are pouring in a continuous manner and we are happy to be associated with Terra Tales closely and actively.
                        
                    </span>
                    <p>Vibhav Agrahari<span>Tendu Leaf Jungle Resort</span></p>
                </li>
                <li>
                    <span class="image-caption">Outsourcing any of the responsibilities is never easy and when we talk of endorsements, it is highly crucial. I have seen people facing challenges and issues with their Marketing Partners. But we are truly fortunate as we joined hands with Terra Tales. The team is proactive, highly responsive and purely dedicated. </span>
                    <span class="image-caption">In fact, there have been instances when they acted as our improvement partner and they took measures on their own. A sense of responsibility, belongingness and ownership makes Terra Tales team stand out from others operating in this domain. All the very best, team!
                        
                    </span>
                    <p>Kashitij Aggarwal<span>Vannraj Resort & Spa</span></p>
                </li>
                <li>
                    <span class="image-caption">The Founder of Terra Tales, Ms Gita Chaudhry, has a wonderful attribute; she does not start endorsing any property for the sake of it. She visits it, feels it, experiences it and discusses the vision and approach at length. This approach helps her and the team to craft effective strategies regarding the positioning of any property and endorsing it and the outcomes are inspiring. My association with her is quite old and I witness freshness in her approach each time as mundane does not fit into their glossary. Good Luck, Terra Tales team. 
                        
                    </span>
                    <p>Lalit Shukla<span>Tiger Lagoon Bandhavgarh</span></p>
                </li>
                <li>
                    <span class="image-caption">Not many entities believe in endorsing such concepts where tourists and travellers come truly closer to Nature and understand how rural communities operate from closest quarters. Terra Tales as our Endorsement Partner employs different tools, techniques and platforms to spread the word that such a concept exists. We are getting highly satisfying outcomes and hope to work with the team for a longer duration.
                        
                    </span>
                    <p>Rupesh Rai<span>The Goat Village, NagTibba</span></p>
                </li>
                <li>
                    <span class="image-caption">Terra Tales Team considers every establishment that they endorse as their own. The Terra Tales Team, led by the highly experienced, Ms Gita Chaudhry, brings forth warmth and a personalized touch and their passion for excellence is clearly visible in every team member. They are not only our Marketing Partners but also part of our team who keep sharing key points to improve further and better. Working with Terra Tales is an enriching experience in its entirety
                        
                    </span>
                    <p>Sunita Kudle<span>La Villa Bethany</span></p>
                </li>
            </ul>

            <div class="nav">
                <span class="prev"></span>
                <span class="next"></span>
            </div>
            
        </div>
    </main>


    <main class="page blog extra-padding mt-5" style="height: auto;">
        <div class="inner-container">

            <h1 class="page-header" style="margin-bottom: 10px;">Good Reads</h1>

            <div class="posts">
                
                <article>
                    <figure>
                        <a href="blog-single-standard.html">
                            <img src="<?php echo base_url('assets/hotel/images/f1.jpg')?>" alt="">
                        </a>
                    </figure>

                    <h2><a href="blog-single-standard.html">If I can see it, I can shoot it</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="blog-single-standard.html">Read more <span>></span></a>

                </article>
                
                <article>
                    <figure>
                        <a href="blog-single-standard.html">
                            <img src="assets/hotel/images/f2.jpg" alt="">
                        </a>
                    </figure>

                    <h2><a href="blog-single-standard.html">Tips for an effective photoshoot</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="blog-single-standard.html">Read more <span>></span></a>

                </article>

                <article>
                    <figure>
                        <a href="blog-single-standard.html">
                            <img src="assets/hotel/images/f3.jpg" alt="">
                        </a>
                    </figure>

                    <h2><a href="blog-single-standard.html">How not to smash your lens and knees</a></h2>
                    <!--<span class="categories">Travel, Shooting</span>-->

                    <p class="excerpt">Vestibulum tellus risus, pretium et facilisis nec, porta in felis. Nullam fermentum, lorem nec tincidunt tempus, lectus venenatis nisi...</p>

                    <a class="read-more" href="blog-single-standard.html">Read more <span>></span></a>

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