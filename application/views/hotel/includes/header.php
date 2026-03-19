<?php // echo "<pre>"; print_r($mainmenu);
error_reporting(0);
  ?>
<header>
        <div class="logo">
            <a href="<?php echo base_url(); ?>hotel">
                <img src="<?php echo base_url('assets/hotel/images/logo.png')?>" alt="">
            </a>
        </div>
        <span class="menu-icon">
            <span></span>
            <span></span>
            <span></span>
        </span>
        <nav>
            <!-- <ul>
               
                <li><a href="#">About Us</a></li>
                <li><a href="#">Services</a></li>
                <li>
                    <a href="#">Resorts & Lodges</a> -->
                    
                    <ul>
                        <?php 
                            $j=0;
					        for($j=0;$j<count($mainmenu);$j++)
					        { 
                                $childmenu=@$mainmenu[$j]['child'];    
                        ?>
                        <li>
                            <a href="<?php echo base_url('hotel/'); ?><?php echo $mainmenu[$j]['AssociatedId']; ?>"><?php echo $mainmenu[$j]['MenuName']; ?></a>
                            <?php if(count($childmenu) > 0 ){  ?>

                                <ul>

                                    <?php //for($i=0; $i=count($childmenu); $i++){ 
                                        
                                        //$subchildmenu=@$childmenu[$i]['subchild'];    
                                     

                                        foreach ($childmenu as $key => $childValue) {
                                            
                                              // echo "<pre>"; print_r($childValue);
                                      
                                    ?>
                                    <li>
                                        
                                        <a href="<?php echo base_url('hotel/hoteldetail/'); ?><?php echo $childValue['AssociatedId']; ?>"><?php echo $childValue['MenuName']; ?></a> 
                                        
                                    </li> 

                                        <?php } ?>
                                </ul>

                            <?php } ?>
                        
                        </li>
                        <?php } ?>
                        <!-- <li><a href="#">The Terraces- Kanatal, Massoorie</a></li>
                        <li><a href="#">Tiger Trails- Tadoba</a></li>
                        <li><a href="#">Vannraj Resort & Spa- Pench</a></li>
                        <li><a href="#">Tendu Leaf Jungle Resort- Panna</a></li>
                        <li><a href="#">Ranthambore Mount Valley Resort</a></li>
                        <li><a href="#">Mandawa Haveli Jaipur</a></li>
                        <li><a href="#">The Desert Resort Mandawa</a></li>
                        <li><a href="#">Castle Mandawa</a></li>
                        <li><a href="#">Windsong Amritsar</a></li> -->
                    </ul>
                <!-- </li>
                <li>
                    <a href="#">Luxury Home Stays</a>
                    
                    <ul>
                        <li><a href="#">La Villa Bethany- Landour</a></li>
                        <li><a href="#">Rock Villa Jabarkhet</a></li>
                    </ul>
                </li>

                <li><a href="#">Our Team</a></li>
                <li><a href="#">Media</a></li>
                <li><a href="#">Blog</a></li>
                <li><a href="#">Contact Us</a></li> 

              
            </ul>-->
        </nav>
        

    </header>