<div id="sidebar-nav" class="sidebar">
  <div class="sidebar-scroll">
	  <nav>
	    <ul class="nav">       
        <!-- *********************************************************************************** -->     
        <li><a href="<?php echo base_url('admin/admin/view'); ?>" class="active"><i class="fa fa-caret-right" style="color: #eee;"></i> <span>  Admin Manager </span></a></li>
        <!-- *********************************************************************************** --> 
        <li><a href="<?php echo base_url('admin/menu/view'); ?>" ><i class="fa fa-caret-right" style="color: #eee;"></i> <span>  Menu Manager </span></a></li>
        <!-- *********************************************************************************** --> 
        <li><a href="<?php echo base_url('admin/staff/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Management Team</span></a></li>
        <!-- *********************************************************************************** -->
        <li><a href="<?php echo base_url('admin/experiences/view'); ?>" ><i class="fa fa-caret-right" style="color: #eee;"></i> <span>  Experiences Manager </span></a></li>
        <!-- *********************************************************************************** --> 
	      <li><a href="<?php echo base_url('admin/glimpsesofindia/view'); ?>" ><i class="fa fa-caret-right" style="color: #eee;"></i> <span>  Glimpses Of India Manager </span></a></li>
         <!-- *********************************************************************************** --> 
	      <li>	
          <a href="#subPages" data-toggle="collapse" class="collapsed"> <i class="fa fa-caret-right" style="color: #eee;"></i> <span> <span>Tour Packages Manager</span> <i class="icon-submenu lnr lnr-chevron-left"></i></a>
          <div id="subPages" class="collapse ">
            <ul class="nav">
              <li><a href="<?php echo base_url('admin/tour_generalinfo/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span> Add/Edit Tour Package </span></a></li> 
              <li><a href="<?php echo base_url('admin/locations/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span> Destinations Manager</span></a></li>   
            </ul>
          </div>
        </li> 
		
        <li>
          <a href="#subPages1" data-toggle="collapse" class="collapsed"> <i class="fa fa-caret-right" style="color: #eee;"></i> <span> <span>Hotels Manager</span> <i class="icon-submenu lnr lnr-chevron-left"></i></a>
          <div id="subPages1" class="collapse ">
            <ul class="nav">
              <li><a href="<?php echo base_url('admin/hoteltype/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Hotel Type</span></a></li> 
              <li><a href="<?php echo base_url('admin/hoteles/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Add/Edit Hotel</span></a></li>
              <li><a href="<?php echo base_url('admin/facilities/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Hotel Facilities Manager</span></a></li>
            </ul>
          </div>
        </li> 


		<li>
          <a href="#subPages2" data-toggle="collapse" class="collapsed"> <i class="fa fa-caret-right" style="color: #eee;"></i> <span> <span>Flash Manager</span> <i class="icon-submenu lnr lnr-chevron-left"></i></a>
          <div id="subPages2" class="collapse ">
            <ul class="nav">
              <li><a href="<?php echo base_url('admin/hotelsliders/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"> </i><span>Hotel Slider</span></a></li> 
              <li><a href="<?php echo base_url('admin/sliders/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"> </i><span>Tour Slider</span></a></li>
             
            </ul>
          </div>
        </li> 

		
		
        <li><a href="<?php echo base_url('admin/faq/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>FAQ Manager</span></a></li>
        <li><a href="<?php echo base_url('admin/testimonials/view'); ?>" class=""><i class="fa fa-caret-right" style="color: #eee;"></i><span>Testimonials Manager</span></a></li>
		
    <!--    <li><a href="<?php echo base_url('admin/sliders/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Flash Manager</span></a></li>  -->
		
        <li><a href="<?php echo base_url('admin/statichome/view'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>CMS Manager</span></a></li>   
        <li><a href="<?php echo base_url('admin/password'); ?>" class=""> <i class="fa fa-caret-right" style="color: #eee;"></i><span>Change Password</span></a></li> 
        <li><a href="<?php echo base_url('admin/login/logout'); ?>" class=""><i class="fa fa-caret-right" style="color: #eee;"></i> <span>Logout</span></a></li>
      </ul>				
    </nav>
  </div>
</div>