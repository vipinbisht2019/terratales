<!doctype html>
<html lang="en">
<head>
<title>Tours Itinerary Add</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<?php include('top.inc.php') ; ?>
<script type="text/javascript" src="<?php echo base_url('assets/tinymce/tinymce.min.js') ?>"></script>
<script type="text/javascript">
tinymce.init({
    selector: "textarea",
	
    theme: "modern",
    width: 680,
    height: 300,
    link_list: [
        {title: 'My page 1', value: 'http://www.tinymce.com'},
        {title: 'My page 2', value: 'http://www.tecrail.com'}
    ],
	
	
    plugins: [
         "code advlist autolink link image lists charmap print preview hr anchor pagebreak",
         "searchreplace wordcount visualblocks visualchars insertdatetime media nonbreaking spellchecker",
         "table contextmenu directionality emoticons paste textcolor responsivefilemanager "
   ],
   
    relative_urls: false,
	convert_urls: false,
	remove_script_host : false,
    browser_spellcheck : true ,
    filemanager_title:"Responsive Filemanager",
    external_filemanager_path:"<?php echo base_url('assets/filemanager/'); ?>",
    external_plugins: { "filemanager" : "<?php echo base_url('assets/filemanager/plugin.min.js') ?>"},
    codemirror: {
    indentOnInit: true, // Whether or not to indent code on init.   codemirror qrcode flickr picasa easyColorPicker
    path: '<?php echo base_url()  ?>assets/tinymce'
  },
  
   image_advtab: false,
   toolbar1: "code | undo redo | bold italic underline | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | styleselect",
   toolbar2: "| responsivefilemanager | image | media | link unlink anchor | print preview code  | youtube | qrcode | flickr | picasa | forecolor backcolor | easyColorPicker"
 });





jQuery(document).ready(function ($) {
      $('.iframe-btn').fancybox({
			  'width'	: 880,
			  'height'	: 570,
			  'type'	: 'iframe',
			  'autoScale'   : false
      });
      
 
			//
			// Handles message from ResponsiveFilemanager
			//
			function OnMessage(e){
			  var event = e.originalEvent;
			   // Make sure the sender of the event is trusted
			   if(event.data.sender === 'responsivefilemanager'){
			      if(event.data.field_id){
			      	var fieldID=event.data.field_id;
			      	var url=event.data.url;
							$('#'+fieldID).val(url).trigger('change');
							$.fancybox.close();

							// Delete handler of the message from ResponsiveFilemanager
							$(window).off('message', OnMessage);
			      }
			   }
			}

		  // Handler for a message from ResponsiveFilemanager
			$('.iframe-btn').on('click',function(){
			  $(window).on('message', OnMessage);
			});


      
      $('#download-button').on('click', function() {
	    ga('send', 'event', 'button', 'click', 'download-buttons');      
      });
      $('.toggle').click(function(){
	    var _this=$(this);
	    $('#'+_this.data('ref')).toggle(200);
	    var i=_this.find('i');
	    if (i.hasClass('icon-plus')) {
		  i.removeClass('icon-plus');
		  i.addClass('icon-minus');
	    }else{
		  i.removeClass('icon-minus');
		  i.addClass('icon-plus');
	    }
      });
});



function open_popup(url)
  {
        alert(url);
        var w = 880;
        var h = 570;
        var l = Math.floor((screen.width-w)/2);
        var t = Math.floor((screen.height-h)/2);
        var win = window.open(url, 'ResponsiveFilemanager', "scrollbars=1,width=" + w + ",height=" + h + ",top=" + t + ",left=" + l);
}

</script>
</head>
  
<body>
	<div id="wrapper">
          <?php include('header.inc.php') ?>	
          <?php include('left.inc.php') ?>	
     
       <div class="main">
		<div class="main-content">
			<div class="container-fluid">
			   <div class="col-md-12">

		   <div class="panel-heading col-md-12 col-xs-12 padding_opx panel-heading_1">
					<div class="col-md-12 col-xs-12 padding_opx">

						<div class="col-md-6 padding_opx">
							<h3 class="panel-title title_h3"><b> <i class="lnr lnr-arrow-right-circle" aria-hidden="true"></i>Tours Itinerary Add</b></h3>
						</div>

						     <div class="col-md-6 padding_opx">
								  <a href="<?php echo base_url('admin/tour_generalinfo/view'); ?>" class="btn btn-primary btn-primary1 pull-right margin_bottom">Return Back</a>
						</div>
					</div>
				</div>

			<div class="panel">
		
				<div class="panel-body">
                
                 <div class="col-md-12 col-xs-12" style="margin-top: 23px;">
                 
                   <div class="panel panel-default text-center">
                    <div class="panel-heading" style="padding-top: 8px; padding-bottom: 0px;">
                
                      <p>	Create Tour Package in few simple steps! </p>
                
                    </div>
                 
                    
                  </div>
                    
              <div class="stepwizard">
                <div class="stepwizard-row">
                    <div class="stepwizard-step col-md-1">
                        <a href="<?php echo base_url('admin/tour_generalinfo/edit?id='.$TourId); ?>"><button type="button" class="btn btn-primary btn-circle">1</button></a>
                        <p>General <br>Info</p>
                    </div>
            
                    <div class="stepwizard-step col-md-1">
                     <a href="<?php echo base_url('admin/tour_pricedestination/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-primary btn-circle" >2</button></a>
                        <p>Destination Info</p>
                    </div>
            
                    <!-- <div class="stepwizard-step col-md-1">
                   <a href="<?php //echo base_url('admin/tour_inclusionexclusion/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-primary btn-circle" >3</button></a>
                        <p>Inclusion<br>Exclusion</p>
                    </div>
             -->
                    <div class="stepwizard-step col-md-1">
                   <a href="<?php echo base_url('admin/tour_itinerary/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-primary btn-circle" disabled="disabled">4</button></a>
                        <p>Itinerary</p>
                    </div>
                    
                      <!-- <div class="stepwizard-step col-md-1">
                 <a href="<?php //echo base_url('admin/tour_hotels/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle" >5</button></a>
                        <p>Hotel</p>
                    </div>
                     -->
              <!--      <div class="stepwizard-step col-md-1">
                    <a href="<?php //echo base_url('admin/tour_sightseeing/edit?TourId='.$TourId); ?>"> <button type="button" class="btn btn-default btn-circle">6</button></a>
                        <p>Sightseeings</p>
                    </div>
                    
                        <div class="stepwizard-step col-md-1">
                         <a href="<?php //echo base_url('admin/tour_transfers/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle">7</button></a>
                            <p>Transfers</p>
                        </div>
                        
                        <div class="stepwizard-step col-md-1">
                        <a href="<?php //echo base_url('admin/tour_flight/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle">8</button></a>
                            <p>Flight</p>
                        </div>
                        
                            <div class="stepwizard-step col-md-1">
                        <a href="<?php //echo base_url('admin/tour_train/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle">9</button></a>
                            <p>Train</p>
                        </div>
                        
                           <div class="stepwizard-step col-md-1">
                          <a href="<?php //echo base_url('admin/tour_bus/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle">10</button></a>
                            <p>Bus</p>
                        </div>
                        
                        <div class="stepwizard-step col-md-1">
                        <a href="<?php //echo base_url('admin/tour_costing/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle">11</button></a>
                            <p>Costing</p>
                        </div>
            
                       <div class="stepwizard-step col-md-1">
                 <a href="<?php //echo base_url('admin/tour_termscondition/edit?TourId='.$TourId); ?>"><button type="button" class="btn btn-default btn-circle" >12</button></a>
                        <p>Term <br>Conditions</p>
                      </div> 
                      -->
                        <!-- <div class="stepwizard-step col-md-1">
                          <a href="<?php //echo base_url('admin/tour_infodetail/edit?TourId='.$TourId); ?>"><button type="button"  class="btn btn-default btn-circle">6</button></a>
                          <p>Tour Info Detail</p>
                        </div>
                         
                        <div class="stepwizard-step col-md-1">
                          <a href="<?php //echo base_url('admin/Tour_quotedetial/edit?TourId='.$TourId); ?>"><button type="button"  class="btn btn-default btn-circle">7</button></a>
                          <p>Tour Quotes Detail</p>
                        </div> -->
                </div>
                </div>
                    
                </div>

<!-- Html ##################################################### IsNightStay IsBreakfast  IsDinner -->
           <div class="col-md-12 col-xs-12 margin_top">
<?php
 
					 // echo"<pre>";
					 //print_r($itinerary_details);
					 //echo"</pre>";
 // ------------------------------ admin form open ---------------------------------
			$attributes = array('class' => 'form-auth-small form-inline', 'name'=>'form1', 'id' => 'form1');
			echo form_open_multipart('admin/tour_itinerary/edit', $attributes);
							
			  $NoofDay=$tour_no_day[0]['NoofDay'];
			  for($i=0;$i<$NoofDay;$i++)
						  {		
							     ?>

		                

		                		 <div class="col-md-12 padding_opx">
		                			
		                			   <div class="col-md-12 form-group padding_opx">
                                          <div class="panel panel-default">
                                             <div class="panel-heading" style="padding-top: 5px;">Day <?php echo $day=$i+1; ?> </div>
                                                <div class="panel-body">
                                            
                                    <!-- ****************************************************************************************************** -->
                                                    <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
                                                       <label class="col-md-2 text-left padding_opx">
                                                          <span> Itinerary Title * </span></label>
                                                            <div class="col-md-5 form-group padding_opx">
                                                        
        <?php
		        $data = array('name' => 'ItineraryTitle[]', 'id' => 'ItineraryTitle', 'value'=>$itinerary_details[$i]['ItineraryTitle'], 'placeholder' => 'Itinerary Title', 'class'=>"form-control margin_bottom");
                                                                  echo form_input($data);
                                        ?>
                                                                 
                                                            </div> 
                                                    </div>
                                    <!-- ****************************************************************************************************** -->   
                                                        <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
                                                          <label class="col-md-2 text-left padding_opx">
                                                            <span> Country   </span></label>
                                                              <div class="col-md-5 form-group padding_opx">
        <?php
		        //$data = array('name' => 'category_id[]', 'id' => 'category_id', 'value'=>$itinerary_details[$i]['category_id'], 'placeholder' => 'Country', 'class'=>"form-control margin_bottom");
                                                                  //echo form_input($data);
                                        ?>
                                                              </div>
                                                       </div> -->
                                   <!-- ****************************************************************************************************** -->
                                                        <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
                                                          <label class="col-md-2 text-left padding_opx">
                                                            <span> City   </span></label>
                                                              <div class="col-md-5 form-group padding_opx">
        <?php
		      //  $data = array('name' => 'city_id[]', 'id' => 'city_id', 'value'=>$itinerary_details[$i]['city_id'], 'placeholder' => 'City', 'class'=>"form-control margin_bottom");
                                                                 // echo form_input($data);
                                        ?>
                                                              </div>
                                                       </div>   -->
                                                       
           
       <!-- ************************************************** Travel Option **************************************************** -->
       <!-- ************************************************** Travel Option **************************************************** -->
      
        <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
          <label class="col-md-2 text-left padding_opx">
            <span> Travel Option ? </span></label>
              <div class="col-md-5 form-group padding_opx">
                                                                  
			  Flight <?php 
			  
			  
			    //  if($itinerary_details[$i]['IsFlight']=='Y')
				  //    {
			    //        $data = array('name'  => "IsFlight[$i]", 'value' => 'Y' , 'id'  => 'IsFlight', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "IsFlight[$i]", 'value' => 'Y' , 'id'  => 'IsFlight', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                 
                  &nbsp;&nbsp;&nbsp; Bus <?php   
			  
			  
			    //  if($itinerary_details[$i]['IsBus']=='Y')
				  //    {
			    //        $data = array('name'  => "IsBus[$i]", 'value' => 'Y' , 'id'  => 'IsBus', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "IsBus[$i]", 'value' => 'Y' , 'id'  => 'IsBus', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                 
                 &nbsp;&nbsp;&nbsp; Train <?php   
			  
			  
			    //  if($itinerary_details[$i]['IsTrain']=='Y')
				  //    {
			    //        $data = array('name'  => "IsTrain[$i]", 'value' => 'Y' , 'id'  => 'IsTrain', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "IsTrain[$i]", 'value' => 'Y' , 'id'  => 'IsTrain', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                                       
                                                              </div>
                                                       </div>                                              
                                                        -->
                                                       
                                                       
        <!-- ************************************************** Travel then no hotels **************************************************** -->
        <!-- **************************************************stay then hotel **************************************************** -->
         
    <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
      <label class="col-md-2 text-left padding_opx">
        <span> Is Night Stay / Journey  ?  </span></label>
          <div class="col-md-8 form-group padding_opx">
                                                                  
			  <?php 
						  
			  //    if($itinerary_details[$i]['IsNightStay']=='Y')
				//      {
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'Y' , 'id'  => 'IsNightStay', 'checked ' => true, 'style'  => 'margin:10px');
				// 	 }
				//   else
				//     {	   
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'Y' , 'id'  => 'IsNightStay', 'style'  => 'margin:10px');
				// 	}  
					  
        //                echo form_radio($data);
                             
				//  ?>  Is Night Stay 
                 
        //          	  <?php 
						  
			  //    if($itinerary_details[$i]['IsNightStay']=='J')
				//      {
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'J' , 'id'  => 'IsNightStay', 'checked ' => true, 'style'  => 'margin:10px');
				// 	 }
				//   else
				//     {	   
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'J' , 'id'  => 'IsNightStay', 'style'  => 'margin:10px');
				// 	}  
					  
        //                echo form_radio($data);
                             
				//  ?>  Journey
                 
        //           <?php 
						  
			  //    if($itinerary_details[$i]['IsNightStay']=='N' || $itinerary_details[$i]['IsNightStay']=='')
				//      {
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'N' , 'id'  => 'IsNightStay', 'checked ' => true, 'style'  => 'margin:10px');
				// 	 }
				//   else
				//     {	   
			  //          $data = array('name'  => "IsNightStay[$i]", 'value' => 'N' , 'id'  => 'IsNightStay', 'style'  => 'margin:10px');
				// 	}  
					  
        //                echo form_radio($data);
                             
				 ?>  No Stay and No Journey
                                       
                                                              </div>
                                                       </div>   -->
                                                       
      <!-- ************************************************** Meal Option **************************************************** -->
      <!-- ************************************************** Meal Option **************************************************** -->
      
        <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
          <label class="col-md-2 text-left padding_opx">
            <span>Meal Option ?</span></label>
              <div class="col-md-5 form-group padding_opx">
              
              	  Tea <?php 
			  
			  
			    //  if($itinerary_details[$i]['IsTea']=='Y')
				  //    {
			    //        $data = array('name'  => "IsTea[$i]", 'value' => 'Y' , 'id'  => 'IsTea', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "IsTea[$i]", 'value' => 'Y' , 'id'  => 'IsTea', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?> 
              
                                                                  
			  Breakfast <?php 
			  
			  
			    //  if($itinerary_details[$i]['IsBreakfast']=='Y')
				  //    {
			    //        $data = array('name'  => "Breakfast[$i]", 'value' => 'Y' , 'id'  => 'Breakfast', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "Breakfast[$i]", 'value' => 'Y' , 'id'  => 'Breakfast', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                 
                  Lunch <?php 
			  
			  
			    //  if($itinerary_details[$i]['IsLunch']=='Y')
				  //    {
			    //        $data = array('name'  => "IsLunch[$i]", 'value' => 'Y' , 'id'  => 'IsLunch', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "IsLunch[$i]", 'value' => 'Y' , 'id'  => 'IsLunch', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                 
                  &nbsp;&nbsp;&nbsp; Dinner <?php   
			  
			  
			    //  if($itinerary_details[$i]['IsDinner']=='Y')
				  //    {
			    //        $data = array('name'  => "Dinner[$i]", 'value' => 'Y' , 'id'  => 'Dinner', 'checked ' => true, 'style'  => 'margin:10px');
					//  }
				  // else
				  //   {	   
			    //        $data = array('name'  => "Dinner[$i]", 'value' => 'Y' , 'id'  => 'Dinner', 'style'  => 'margin:10px');
					// }  
					  
          //              echo form_checkbox($data);
                             
				 ?>  
                                       
                </div>
          </div>   -->
          
          
          <!-- <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
          <label class="col-md-2 text-left padding_opx">
            <span> Guide Required ? </span></label>
              <div class="col-md-5 form-group padding_opx">
                                                                  
			 <?php 
						  
			  //    if($itinerary_details[$i]['IsGuide']=='Y')
				//      {
			  //          $data = array('name'  => "IsGuide[$i]", 'value' => 'Y' , 'id'  => 'IsGuide', 'checked ' => true, 'style'  => 'margin:10px');
				// 	 }
				//   else
				//     {	   
			  //          $data = array('name'  => "IsGuide[$i]", 'value' => 'Y' , 'id'  => 'IsGuide', 'style'  => 'margin:10px');
				// 	}  
					  
        //                echo form_radio($data);
                             
				//  ?>  Yes
                 
        //          	  <?php 
						  
			  //    if($itinerary_details[$i]['IsGuide']=='N' || $itinerary_details[$i]['IsGuide']=='')
				//      {
			  //          $data = array('name'  => "IsGuide[$i]", 'value' => 'J' , 'id'  => 'IsGuide', 'checked ' => true, 'style'  => 'margin:10px');
				// 	 }
				//   else
				//     {	   
			  //          $data = array('name'  => "IsGuide[$i]", 'value' => 'J' , 'id'  => 'IsGuide', 'style'  => 'margin:10px');
				// 	}  
					  
        //                echo form_radio($data);
                             
				 ?>  No
      
   
                          </div>
                   </div>          -->
            
            <?php 
     

      // if ($itinerary_details[$i]['Description'] == '') {
                                         
                   
                              /*       $design = '
                        <table class="table">
                        <tbody>
                        <tr>
                        <td>
                        <p>Gurugram</p>
                        </td>
                        <td>&nbsp;</td>
                        <td>
                        <p>Dep 5:30 AM</p>
                        </td>
                        </tr>
                        <tr>
                        <td colspan="3">
                        <p><strong>Break fast at Yamuna Expressway Arr. 08.30 AM Dep. 9.00 AM</strong></p>
                        </td>
                        </tr>

                        <tr>
                        <td>
                        <p>Agra Fort</p>
                        </td>
                        <td>
                        <p>Arr. 11.00 Am</p>
                        </td>
                        <td>
                        <p>Dep. 12.30 PM</p>
                        </td>
                        </tr>

                        <tr>
                        <td>
                        <p>Shopping</p>
                        </td>
                        <td>
                        <p>Arr. 12.30 PM</p>
                        </td>
                        <td>
                        <p>Dep. 01.30 PM</p>
                        </td>
                        </tr>


                        <tr>
                        <td colspan="3">
                        <p><strong>Lunch Break 01.30 PM Dep. 02.30 PM</strong></p>
                        </td>
                        </tr>

                        <tr>
                        <td>
                        <p>Taj Mahal</p>
                        </td>
                        <td>
                        <p>Arr. 02.30 PM</p>
                        </td>
                        <td>
                        <p>Dep. 04.30 PM</p>
                        </td>
                        </tr>
                        <tr>
                        <td>
                        <p>&nbsp;</p>
                        </td>
                        <td>
                        <p>&nbsp;</p>
                        </td>
                        <td>&nbsp;</td>
                        </tr>
                        <tr>
                        <td>
                        <p>Mathura (lord krishna temple)</p>
                        </td>
                        <td>
                        <p>Arr. 06.00 PM</p>
                        </td>
                        <td>
                        <p>Dep. 07.00 PM</p>
                        </td>
                        </tr>
                        <tr>
                        <td>
                        <p>Vrindavan</p>
                        </td>
                        <td>
                        <p>Arr. 07.15 PM</p>
                        </td>
                        <td>
                        <p>Dep. 08.15 PM</p>
                        </td>
                        </tr>
                        <tr>
                        <td colspan="3">
                        <p><strong>Dinner Break at&nbsp;</strong><strong>Yamuna Expressway</strong><strong>&nbsp;Arr. 09.00 PM Dep. 10.00 PM</strong></p>
                        </td>
                        </tr>
                        <tr>
                        <td>
                        <p>Gurugram</p>
                        </td>
                        <td>
                        <p>Arr. 12:00 MidNight</p>
                        </td>
                        </tr>
                        </tbody>
                        </table>'*/;
                        // }
                        // else 
                        //  {
                        //     $design = $itinerary_details[$i]['Description'];
                        //  }                                            
              

             ?>

                                           <!-- ****************************************************************************************************** -->
                                                        <div class="form-group col-md-12 col-xs-12" style="margin-bottom: 10px;">
                                                          <label class="col-md-2 text-left padding_opx">
                                                            <span> Description  </span></label>
             
                                                              <div class="col-md-5 form-group padding_opx">
        <?php
		    $data = array('name'  => 'Description[]', 'id' => 'Description','value'=>$itinerary_details[$i]['Description'],  'placeholder' => 'Description ', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                        ?>
                                                              </div>
                                                       </div> 
                                                       
                                                        

                                             </div>
                                          </div>
                                      </div>
		                		  </div>
                                
                             <?php
							        	$data = array("ItenaryDay[$i]"  => $day);
										echo form_hidden($data);
							  } ?>   
                                
                                  
                    
                               <div class="col-md-12 padding_opx">
                                 <label class="col-md-2 text-left padding_opx"></label>
                                  <div class="col-md-5 form-group padding_opx"> 

									<?php
                                            
                                        $data = array('flag'  => 'yes');
                                        echo form_hidden($data);
										
										$data = array('TourId'  => $TourId);
										echo form_hidden($data);
										
									
                                        //-------------------------------------------------------------------------------------------------------------------			
                                        $data = array('name'  => 'smt_enter', 'value' => 'Save',   'class'=>"btn btn-primary");
                                        echo form_submit($data);
										
										 $data = array('name'  => 'smt_enter_nxt', 'value' => 'Save & Next',   'class'=>"btn btn-primary");
                                          echo form_submit($data);
                                    ?>
                                    
                            </div>
                            </div>
                                
						       <?php 
							           // ------------------------------ admin form open ---------------------------------
							               echo form_close(); 
							       ?>
						</div>

<!--Html ##################################################  -->
				</div>
			</div>
		</div>
	</div>
  </div>
</div>
     
     
		
        
		<div class="clearfix"></div>
		<?php include('footer.inc.php') ?>	
	</div>
	

</body>
</html>