<!doctype html>
<html lang="en">
<head>
<title>Tours Add</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<?php include('top.inc.php') ?>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script>
<script>
$(document).ready(function(){
    //group add limit
    var maxGroup = 10;
    
    //add more fields group
    $(".addMore").click(function(){
        if($('body').find('.fieldGroup').length < maxGroup){
            var fieldHTML = '<div  class=" col-md-12 form-group fieldGroup">'+$(".fieldGroupCopy").html()+'</div>';
            $('body').find('.fieldGroup:last').after(fieldHTML);
        }else{
            alert('Maximum ' + maxGroup + ' groups are allowed.');
        }
    });
	
	 $(".addMoreDept").click(function(){
        if($('body').find('.fieldGroup').length < maxGroup){
            var fieldHTML = '<div  class=" col-md-12 form-group fieldGroup">'+$(".fieldGroupDept").html()+'</div>';
            $('body').find('.fieldGroup:last').after(fieldHTML);
        }else{
            alert('Maximum ' + maxGroup + ' groups are allowed.');
        }
    });
    
    //remove fields group
    $("body").on("click",".remove",function(){ 
        $(this).parents(".fieldGroup").remove();
    });
});
</script>
<script type="text/javascript" src="<?php echo base_url('assets/tinymce/tinymce.min.js') ?>"></script>
<script type="text/javascript">
tinymce.init({
    selector: "#TourDescription,#TourInfo",
	
	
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
							<h3 class="panel-title title_h3"><b> <i class="lnr lnr-arrow-right-circle" aria-hidden="true"></i>Tours General Add</b></h3>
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

	<p>	Create Tour Package in 7 simple steps! </p>

	</div>
 
    
  </div>
	
    <div class="stepwizard">
      <div class="stepwizard-row">

        <div class="stepwizard-step col-md-1">
            <button type="button" class="btn btn-primary btn-circle" disabled="disabled">1</button>
            <p>General Info</p>
        </div>

        <div class="stepwizard-step col-md-1">
            <button type="button" class="btn btn-default btn-circle" disabled="disabled">2</button>
            <p>Destination Info</p>
        </div>

        <div class="stepwizard-step col-md-1">
            <button type="button" class="btn btn-default btn-circle" disabled="disabled">3</button>
            <p>Inclusion<br>Exclusion</p>
        </div>

        <div class="stepwizard-step col-md-1">
            <button type="button" class="btn btn-default btn-circle" disabled="disabled">4</button>
            <p>Itinerary</p>
        </div>
                <div class="stepwizard-step col-md-1">
            <button type="button" class="btn btn-default btn-circle" disabled="disabled">5</button>
            <p>Hotel</p>
        </div>
        
          
     	<div class="stepwizard-step col-md-1">
             <button type="button" class="btn btn-default btn-circle">6</button>
             <p>Tour Info Detail</p>
          </div> 
          
          <div class="stepwizard-step col-md-1">
             <button type="button" class="btn btn-default btn-circle">7</button>
             <p>Tour Quotes Detail</p>
          </div> 
         
    </div>
</div>
	
</div>


<!-- Html ##################################################### -->

                   <div class="col-md-12 col-xs-12 margin_top">
                   
                                  <?php
                                    if($error = $this->session->flashdata('locations')){  ?>
                                    
                                      <div class="alert alert-danger alert-dismissable">
                                          <?= $error ?>
                                      </div>
                                    
                                    <?php        
                                      }
                          
						 
										$attributes = array('class' => 'form-auth-small form-inline', 'name'=>'form1', 'id' => 'form1');
										echo form_open_multipart('admin/tour_generalinfo/add', $attributes);
							     ?>

		                

		                		 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Name *</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TourName'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'TourName', 'id' => 'TourName', 'value'=>set_value('TourName'), 'placeholder' => 'Tour Name', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		  </div>
                                  
                                  <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour URL *</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('tour_slug'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'tour_slug', 'id' => 'tour_slug', 'value'=>set_value('tour_slug'), 'placeholder' => 'Tour URL', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		  </div>
                                  
                                  
                                  
		                		 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Places Covered *</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TourTitle'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'TourTitle', 'id' => 'TourTitle', 'value'=>set_value('TourTitle'), 'placeholder' => 'Place Covered', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		  </div>
                                  
                               
                                  <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Code </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('TourCode'); ?></span>
                                       <?php
              // $data = array('name'  => 'TourCode', 'id' => 'TourCode', 'value'=>set_value('TourCode'), 'placeholder' => 'Tour Code', 'class'=>"form-control margin_bottom");
                      // echo form_input($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                
                               
                                <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Theme  * </label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('TheamsId'); ?></span>
                                   <?php
								
											// unset($options);									
									    //     $options['']='Select Theme ';
											// foreach($tour_theams_dropdown as $val)
										  //      {
										  //      	//print_r($val);
											// 	   $options[$val['TheamsId']] = $val['TheamsName'];
											//    }		
											//  $selected=set_value('TheamsId');	
										  //    echo form_dropdown('TheamsId', $options,'','class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div> -->
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Tours Type</label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('tours_type'); ?></span>
                                   <?php
								
											unset($options);									
									        $options['']='Select Tours ';
                          $options['inbound'] = 'Inbound';
                          $options['domestic'] = 'Domestic';
                          $options['outbound'] = 'Outbound';
                         // $options['extensions'] = 'Extensions';
											    $selected=set_value('tours_type');	
										     echo form_dropdown('tours_type', $options,'','class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>
                          
                               
                               <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Package Rating </span></label>
		                			   <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
										// $options = array
										// 	(
										//     	'1' => 1,
										// 	    '2' => 2,
										// 		'3' => 3,
										// 		'4' => 4,
										// 		'5' => 5,
											
										// 	);
												
										// 	$selected=set_value('Rating');							
										// 	echo form_dropdown('Rating', $options, $selected,'class="form-control margin_bottom"');
                                     ?>
                                 
                                      </div>
		                		</div> -->
                                           
                                           
                                   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Number of Nights </span></label>
		                			   <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
										$options = array
											(
										    	'0' => 0,
												'1' => 1,
											    '2' => 2,
												'3' => 3,
												'4' => 4,
												'5' => 5,
												'6' => 6,
												'7' => 7,
												'8' => 8,
												'9' => 9,
												'10' => 10,
												'11' => 11,
												'12' => 12,
												'13' => 13,
												'14' => 14,
												'15' => 15,
												'16' => 16,
											
											);
												
											$selected=set_value('NoofNight');							
											echo form_dropdown('NoofNight', $options, $selected,'class="form-control margin_bottom"');
                                     ?>
                                 
                                      </div>
		                		</div>               
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> No of Day </span></label>
		                			   <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
										$options = array
											(
										    	'1' => 1,
											    '2' => 2,
												'3' => 3,
												'4' => 4,
												'5' => 5,
												'6' => 6,
												'7' => 7,
												'8' => 8,
												'9' => 9,
												'10' => 10,
												'11' => 11,
												'12' => 12,
												'13' => 13,
												'14' => 14,
												'15' => 15,
												'16' => 16,
												'17' => 17,
											
											);
												
											$selected=set_value('NoofDay');							
											echo form_dropdown('NoofDay', $options, $selected,'class="form-control margin_bottom"');
                                     ?>
                                 
                                      </div>
		                		</div> 
                           
                                 <!-- <div class="col-md-12 padding_opx">
                                        <label class="col-md-2 text-left padding_opx">Availability</label>
                                        <div class="col-md-2 form-group padding_opx">
                               <?php
                                   
                                  //   $options = array
                                  //   (
                                  //       ''=>'Select',
                                  //       'A'=>'All Round',
                                  //       'S' => 'Only Summer',
                                  //       'W' => 'Only Winter',
                                    
                                  //   );
                                    
                                  //  $selected=set_value('availability');
                                                  
                                  //   echo form_dropdown('availability', $options, $selected,'class="form-control margin_bottom"');
                                    ?>
                          </div>
                               </div>   
                                 <div class="col-md-12 padding_opx">
                                        <label class="col-md-2 text-left padding_opx">Hotel Rating</label>
                                        <div class="col-md-2 form-group padding_opx">
                               <?php
                                   
                                  //   $options = array
                                  //   (
                                        
                                     
                                  //     ''=>'Select',
                                        
                                  //     '3' => '3',
                                  //     '4' => '4',
                                  //     '5' => '5',
                                  //     '3-4'=>'3-4',
                                  //     '3-5' => '3-5',
                                  //     '4-5'=>'4-5',
                                  //     '3-4-5' => '3-4-5',
                                  
                                    
                                  //   );
                                    
                                  //  $selected=set_value('hotelrating');
                                                  
                                  //   echo form_dropdown('hotelrating', $options, $selected,'class="form-control margin_bottom"');
                                    ?>
                          </div> -->
                               </div>   
                                <!-- ------------------------------------------ -->
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Sort Order </span></label>
		                			   <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
									 
               $data = array('name'  => 'SortOrder', 'id' => 'SortOrder', 'value'=>set_value('SortOrder'), 'placeholder' => 'Sort Order', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		  </div>             
                                       
                                	<!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Tag Line 1</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
             //  $data = array('name'  => 'tourTagline1', 'id' => 'tourTagline1', 'value'=>set_value('tourTagline1'), 'placeholder' => 'Tour Tag Line1', 'class'=>"form-control margin_bottom");
                      // echo form_textarea($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                  
                                  <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Tag Line 2</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
              //  $data = array('name'  => 'tourTagline2', 'id' => 'tourTagline2', 'value'=>set_value('tourTagline2'), 'placeholder' => 'Tour Tag Line2', 'class'=>"form-control margin_bottom");
              //          echo form_textarea($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                
                                
                                   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Description *</label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TourDescription'); ?></span>
                                    <?php
								     
                                        $data = array('name'  => 'TourDescription', 'id' => 'TourDescription','value'=>set_value('Description') ,  'placeholder' => 'Description ', 'class'=>"form-control margin_bottom");
                                        echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
                               
                                 <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Tour Info </label>
		                			<div class="col-md-8 form-group padding_opx">
                                    
                                    <?php
                                       // $data = array('name'  => 'TourInfo', 'id' => 'TourInfo','value'=>set_value('Description') ,  'placeholder' => 'Tour Info ', 'class'=>"form-control margin_bottom");
                                        // echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>   -->
                               
                               
                               
                               
                              
                            <!--   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Is view in website ? </label>
		                			<div class="col-md-8 form-group padding_opx">
                                    
                              <?php
									    /* if(set_value('TourType')=='T')   
										    {
											  $radio_is_checked_t = 1;
											}  
										elseif(set_value('TourType')=='H')   
										    {
											  $radio_is_checked_h = 1;
											} 	
										 else
										   {
										     $radio_is_checked_t = 1;
										   }	
											
											echo form_radio('TourType', 'T', $radio_is_checked_t, 'id=female');
											echo"&nbsp; Yes &nbsp;&nbsp;&nbsp;&nbsp;";
											
											echo form_radio('TourType', 'H', $radio_is_checked_h, 'id=female');
											echo"&nbsp; No";*/
                                  ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div> -->
                                  
                                   <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Frequency  </label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('TourCatId'); ?></span>
                                   <?php
								
											// unset($options);									
											// foreach($tour_frequency_dropdown as $val)
										  //      {
											// 	   $options[$val['TourFrequencyId']] = $val['TourFrequency'];
											//    }		
											//  $selected=set_value('TourFrequencyId');	
										  //    echo form_dropdown('TourFrequencyId', $options,'','class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>    -->
                               
                                <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Tour Start Year/Month </label>
		                			<div class="col-md-3 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('TourCatId'); ?></span>
                                   <?php
								
											// unset($options);									
									      
										  //    $currentyear=date('Y');
											//  $options[0] = 'Selec t Year';
											// for($y=$currentyear;$y<$currentyear+2;$y++)
										  //      {
											// 	   $options[$y] = $y;
											//    }		
											//  $selected=set_value('TourStartYear');	
										  //    echo form_dropdown('TourStartYear', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                                  
                                  
                                  <div class="col-md-3 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('TourCatId'); ?></span>
                                   <?php
							
								
											// unset($options);									
									    //      $options[0] = 'Select Month';
											//  $months = array('Jan','Feb','March','April','May','June','July','Aug','Sept','Oct','Nov','Dec');
											//  foreach($months as $month){
											 
											//  	$options[$month] = $month;
											 
											//  }
										
											//  $selected=set_value('TourStartMonth');	
										  //    echo form_dropdown('TourStartMonth', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                                  
                               </div>      -->
                               
                               
                               
                       <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Youtube Video </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
            //   $data = array('name'  => 'YouTubeLink', 'id' => 'YouTubeLink', 'value'=>set_value('YouTubeLink'), 'placeholder' => 'Youtube Video Link', 'class'=>"form-control margin_bottom");
                      // echo form_input($data);
                                        ?>
                                      </div>
		                		  </div>
                                  
                                  
                                  <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Google Map Link </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
              // $data = array('name'  => 'googlemap', 'id' => 'googlemap', 'value'=>set_value('googlemap'), 'placeholder' => 'Google Map Link', 'class'=>"form-control margin_bottom");
                   //    echo form_input($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                  
                                   <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Notes</span></label>
		                			   <div class="col-md-8 form-group padding_opx">
                                      
                                   
                                         <?php
                                       // $data = array('name'  => 'tournotes', 'id' => 'tournotes','value'=>set_value('tournotes') ,  'placeholder' => 'Tour Notes ', 'class'=>"form-control margin_bottom");
                                        // echo form_textarea($data);
                                    	?>
                                        <p>&nbsp;</p>
                                      </div>
		                		  </div> -->
                                  
                                  
                                  
                                    <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Starting Price</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
               //$data = array('name'  => 'tour_price', 'id' => 'tour_price', 'value'=>set_value('tour_price'), 'placeholder' => 'Tour Starting Price', 'class'=>"form-control margin_bottom");
                      // echo form_input($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                  
                                    <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Availability</span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
               //$data = array('name'  => 'tour_availability', 'id' => 'tour_availability', 'type' => "date", 'value'=>set_value('tour_availability'), 'placeholder' => 'Tour Availability', 'class'=>"form-control margin_bottom");
                      // echo form_textarea($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                  
                                   <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Included </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                      
                                       <?php
									     
              //  $data = array('name'  => 'tour_included', 'id' => 'tour_included', 'value'=>set_value('tour_included'), 'placeholder' => 'Tour Included', 'class'=>"form-control margin_bottom");
              //          echo form_input($data);
                                        ?>
                                      </div>
		                		  </div> -->
                                  
                                   <!-- <div class="col-md-12 padding_opx">
		                				<label class="col-md-1 text-left padding_opx">Tour Departures Month & Dates</label>
                            <div class="col-md-2 form-group padding_1px">
                                                <?php 				
                            
                                              //     unset($options);									
                                              //     $options[0] = 'Select Month';
                                              // $months = array('Jan','Feb','March','April','May','June','July','Aug','Sept','Oct','Nov','Dec');
                                              // foreach($months as $month){
                                              
                                              //   $options[$month] = $month;
                                              
                                              // }
                                              // $selected=$edit_generalinfo[0]['month'];	
                                              //   echo form_dropdown('month[]', $options,$selected,'class="form-control margin_bottom"');

                                                ?>
                                        </div>

                                        <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                                 // $data = array('name'  => 'departure_date[]', 'id' => 'departure_date', 'type' => "date", 'value'=>$edit_generalinfo[0]['departure_date'], 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                                                //  echo form_input($data);
					  
                                             ?>
                                        </div>

                                        <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                                //  $data = array('name'  => 'departure_date2[]', 'id' => 'departure_date2', 'type' => "date", 'value'=>$edit_generalinfo[0]['departure_date2'], 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                                                 // echo form_input($data);
					  
                                             ?>
                                        </div>

                                        <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                                //  $data = array('name'  => 'departure_date3[]', 'id' => 'departure_date3', 'type' => "date", 'value'=>$edit_generalinfo[0]['departure_date3'], 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                                                //  echo form_input($data);
					  
                                             ?>
                                        </div>

                                        <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                               //   $data = array('name'  => 'departure_date4[]', 'id' => 'departure_date4', 'type' => "date", 'value'=>$edit_generalinfo[0]['departure_date4'], 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                                                //  echo form_input($data);
					  
                                             ?>
                                        </div>
                                          
                              
                                           <div class="col-md-1 "> 
                                                 <a href="javascript:void(0)" class="btn btn-success addMoreDept"><span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"></span> Add</a>
                                            </div>
                                  
                               		</div>     
                             <div class="row">
                                 <div class="col-lg-12  fieldGroup">
                                  
                                  </div>
                            </div> -->
							
							
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Home Page Image (190 X 227) </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'homeimage_short',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                          
                               
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> list Page Image (272 X 158) </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'homeimage',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                         <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Tour Header Image (1600 X 500)  </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'tourheaderimage',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                              
                        <!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Tour Detail Slider Image (850 X 450) </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
                                            //$data = array('name'  => 'SmallImage[]',  'class'=>"form-control margin_bottom");
                                           // echo form_upload($data);
                                          ?>
                                      </div>
                                      
                                       <div class="col-md-1 "> 
                                         <a href="javascript:void(0)" class="btn btn-success addMore"><span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"></span> Add</a>
                                       </div>
		                		</div> -->
                                
                           <!-- ***************************** appending fields ************************************** -->              
                       
                        
                              
                       <!-- ***************************** appending fields ************************************** -->  
                                
                              
                              
                    <!---  <div class="row">
                        <div class="col-md-6 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Is View Home ?</label>
		                			<div class="col-md-8 form-group padding_opx">
                            <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('Description'); ?></span>
                            <?php
                              // $data = array(
                              // 'name'        => 'IsView',
                              // 'id'          => 'IsView',
                              // 'value'       => 'Y',
                                                          
                              // );
                              
                              // echo form_checkbox($data);

                              
                              
                            ?>
                               
		                		  </div>
                        </div>   
                               
                     <div class="col-md-6 padding_opx">
		                		<label class="col-md-2 text-left padding_opx">Is Fix Departures ?</label>
                        <div class="col-md-8 form-group padding_opx">
                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('IsFixDepartures'); ?></span>
                            <?php

                              // $options = array
                              // (
                              //     'Y' => 'Yes',
                              //     'N' => 'No',

                              // );
                                            
                              // echo form_dropdown('IsFixDepartures', $options, '','class="form-control margin_bottom"');

                            ?>
                               
		                		  </div>
                        </div> 
                      </div> -->
                               
                               
                    <!--<div class="row">
                       <div class="col-md-6 padding_opx">
                        <label class="col-md-2 text-left padding_opx">Is Tailor Made ?</label>
                        <div class="col-md-8 form-group padding_opx">
                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('IsTailormade'); ?></span>
                            <?php
                            

                              // $options = array
                              // (
                              //     'Y' => 'Yes',
                              //     'N' => 'No',
  
                              // );
                                            
                              // echo form_dropdown('IsTailormade', $options, '','class="form-control margin_bottom"');
                            ?>
                               
		                		</div>
                      </div> 
                               
                      <div class="col-md-6 padding_opx">
		                		<label class="col-md-2 text-left padding_opx">Is Flight Included ?</label>
		                		<div class="col-md-8 form-group padding_opx">
                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('IsFlightIncluded'); ?></span>
                          <?php	
                           
                          //  $options = array
                          //   (
                          //       'Y' => 'Yes',
                          //       'N' => 'No',

                          //   );
                                          
                          //   echo form_dropdown('IsFlightIncluded', $options, '','class="form-control margin_bottom"');

                          ?>
                               
		                		</div>
                      </div>                              
                    </div>-->
                    <!-- <div class="row">
                        <div class="col-md-6 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Is Offers?</label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('Description'); ?></span>
                                    <?php

                                          // $options = array
                                          // (
                                          //     'Y' => 'Yes',
                                          //     'N' => 'No',

                                          // );
                                                        
                                          // echo form_dropdown('IsOffers', $options, '','class="form-control margin_bottom"');

								     		
                                    ?>
                               
		                		  </div>
                        </div>   
                        <div class="col-md-6 padding_opx"></div>
                                
							      </div> -->
								
								
                  <div class="col-md-12 padding_opx">
		                <label class="col-md-2 text-left padding_opx"> Is Beach Holidays? </label>
		                <div class="col-md-2 form-group padding_opx">
                      <?php
                        $options = array
                        (
                          'N' => 'No',
                            'Y' => 'Yes',
                        );
                                      
                        echo form_dropdown('IsBeachHolidays', $options, '','class="form-control margin_bottom"');
                      ?>
		                </div>
								  </div> 
								
								<!--------------------------------- Best Selling Package -------------------------------------- -->
								<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx"> Is Best Selling Package? </label>
		                			<div class="col-md-2 form-group padding_opx">
                                   <?php
											$options = array
											(
												'N' => 'No',
										    	'Y' => 'Yes',
											);
																		
											echo form_dropdown('IsBestSellingPackage', $options, '','class="form-control margin_bottom"');
                                    ?>
		                		  </div>
								</div>
																
								<!--------------------------------- Popular Tour -------------------------------------- -->
								<!-- <div class="col-md-12 padding_opx">
		              <label class="col-md-2 text-left padding_opx"> Is Popular Tour? </label>
		                <div class="col-md-2 form-group padding_opx">
                      <?php								     
                        // $options = array
                        // (
                        //   'N' => 'No',
                        //     'Y' => 'Yes',
                        // );
                                      
                        // echo form_dropdown('IsPopularTour', $options, '','class="form-control margin_bottom"');
                      ?>
		                </div>
								</div>                   -->
                               
								<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx"> Status </label>
		                			<div class="col-md-2 form-group padding_opx">
                                   <?php
								     // ------------------------------ status form  ---------------------------------
											$options = array
											(
										    	'Y' => 'Active',
											    'N' => 'Inactive',
											
											);
																		
											echo form_dropdown('Status', $options, '','class="form-control margin_bottom"');
                                    ?>
		                		  </div>
								</div>   
                    
                               <div class="col-md-12 padding_opx">
                                 <label class="col-md-2 text-left padding_opx"></label>
                                  <div class="col-md-5 form-group padding_opx">

									<?php
                                            
                                        $data = array('flag'  => 'yes');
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
                        
                        
                        
                        <div class="col-md-12 fieldGroupCopy" style="display: none;">
		                			<div class="col-md-2 text-left padding_opx">
		                				<span> Big Image  </span>
		                			</div>
		                		  <div class="col-md-5 form-group padding_opx">

                            <?php
                              // ------------------------------ Login Id form open ---------------------------------
                              $data = array('name'  => 'SmallImage[]',  'class'=>"form-control margin_bottom");
                              echo form_upload($data);
                            ?>
                          </div>
                          <div class="col-md-1 "> 
                          	<a href="javascript:void(0)" class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
                    			</div>
                    
                         <div class="col-md-12 fieldGroupDept" style="display: none;">
		                			<label class="col-md-1 text-left padding_opx">Tour Departures Month & Dates </label>
                          <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                            unset($options);									
                                            $options[0] = 'Select Month';
                                            $months = array('Jan','Feb','March','April','May','June','July','Aug','Sept','Oct','Nov','Dec');
                                            foreach($months as $month){
                                            
                                              $options[$month] = $month;
                                            
                                            }
                                            $selected=$edit_generalinfo[0]['month'];	
                                            echo form_dropdown('month[]', $options,$selected,'class="form-control margin_bottom"');
                                             
                                             
                                             ?>
                                      </div>


                                      <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                             
                                                  $data = array('name'  => 'departure_date[]', 'id' => 'departure_date', 'type' => "date", 'value'=>set_value('departure_date'), 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                           echo form_input($data);
                                             
                                             
                                             ?>
                                      </div>
                                      <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                             
                                                  $data = array('name'  => 'departure_date2[]', 'id' => 'departure_date2', 'type' => "date", 'value'=>set_value('departure_date2'), 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                           echo form_input($data);
                                             
                                             
                                             ?>
                                      </div>
                                      <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                             
                                                  $data = array('name'  => 'departure_date3[]', 'id' => 'departure_date3', 'type' => "date", 'value'=>set_value('departure_date3'), 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                           echo form_input($data);
                                             
                                             
                                             ?>
                                      </div>
                                      <div class="col-md-2 form-group padding_1px">
                                             <?php 
                                             
                                                  $data = array('name'  => 'departure_date4[]', 'id' => 'departure_date4', 'type' => "date", 'value'=>set_value('departure_date4'), 'placeholder' => 'Departure Date', 'class'=>"form-control margin_bottom");
                           echo form_input($data);
                                             
                                             
                                             ?>
                                      </div>
                                       <div class="col-md-1 "> 
                          <a href="javascript:void(0)" class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
                    </div>
	          	</div>
                        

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