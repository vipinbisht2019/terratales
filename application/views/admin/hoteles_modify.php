<!doctype html>
<html lang="en">
<head>
<title>Hotel Modify</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<?php include('top.inc.php') ?>
<script type="text/javascript" src="<?php echo base_url('assets/tinymce/tinymce.min.js') ?>"></script>
<script type="text/javascript">
tinymce.init({
    selector: "#Overview,#hotel_property,#facilities_amenities,#activities",
	  formats: {
    alignleft: {selector : 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes : 'left'},
    aligncenter: {selector : 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes : 'center'},
    alignright: {selector : 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes : 'right'},
    alignjustify: {selector : 'p,h1,h2,h3,h4,h5,h6,td,th,div,ul,ol,li,table,img', classes : 'full'},
    bold: {inline : 'span', 'classes' : 'bold'},
    italic: {inline : 'span', 'classes' : 'italic'},
    underline: {inline : 'span', 'classes' : 'underline', exact : true},
    strikethrough: {inline : 'del'},
    forecolor: {inline : 'span', classes : 'forecolor', styles : {color : '%value'}},
    hilitecolor: {inline : 'span', classes : 'hilitecolor', styles : {backgroundColor : '%value'}},
    custom_format: {block : 'h1', attributes : {title : 'Header'}, styles : {color : 'red'}}
  },

	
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

	$("body").on("click",".remove",function(){ 
        $(this).parents(".fieldGroup").remove();
    });

});
	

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
							<h3 class="panel-title title_h3"><b> <i class="lnr lnr-arrow-right-circle" aria-hidden="true"></i>Hotel Modify</b></h3>
						</div>

						     <div class="col-md-6 padding_opx">
								  <a href="<?php echo base_url('admin/hoteles/view'); ?>" class="btn btn-primary btn-primary1 pull-right margin_bottom">Return Back</a>
						</div>
					</div>
				</div>

			<div class="panel">
		
				<div class="panel-body">

<!-- Html ##################################################### -->

                   <div class="col-md-12 col-xs-12 margin_top">
                   
                                  <?php
                                    if($error = $this->session->flashdata('hoteles')){  ?>
                                    
                                      <div class="alert alert-danger alert-dismissable">
                                          <?= $error ?>
                                      </div>
                                    
                                    <?php        
                                      }
                          
							
							          // ------------------------------ admin form open ---------------------------------
										$attributes = array('class' => 'form-auth-small form-inline', 'name'=>'form1', 'id' => 'form1');
										echo form_open_multipart('admin/hoteles/edit', $attributes);
							     ?>
                                 
                                 
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Hotel Type* </label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('hoteltypeId'); ?></span>
                                   <?php
								
											unset($options);									
									        $options['']='Select Hotel Type';
											foreach($hoteltype as $val)
										       {
												   $options[$val['hoteltypeId']] = $val['hoteltypeName'];
											   }		
											  $selected=$edit_hoteles[0]['hoteltypeId'];	
										     echo form_dropdown('hoteltypeId', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>          
		                

		                		<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Hotel Name * </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('HotelName'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'HotelName', 'id' => 'HotelName', 'value'=>$edit_hoteles[0]['HotelName'], 'placeholder' => 'Hotel Name', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>
                                
                                
                                
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Rating  </label>
		                			<div class="col-md-2 form-group padding_opx">
                                    <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('StarRating'); ?></span>
                                   <?php
								     // ------------------------------ adm_status form  ---------------------------------
											$options = array
											(
										    	'1'         => '1 Star',
											    '2'         => '2 Star',
												'3'         => '3 Star',
												'4'         => '4 Star',
												'5'         => '5 Star',
											
											);
											
											 $selected=$edit_hoteles[0]['StarRating'];
																		
											echo form_dropdown('StarRating', $options, $selected ,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div> 
                               
                               
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Location  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Locality'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'Locality', 'id' => 'Locality', 'value'=>$edit_hoteles[0]['Locality'], 'placeholder' => 'Location', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>  
                                
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> City  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('City'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
											$data = array('name'  => 'City', 'id' => 'City', 'value'=>$edit_hoteles[0]['City'], 'placeholder' => 'City', 'class'=>"form-control margin_bottom");
													echo form_input($data);
                                        ?>
                                      </div>
		                		</div>  
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> State  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('State'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'State', 'id' => 'State', 'value'=>$edit_hoteles[0]['State'], 'placeholder' => 'State', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>  
                                
                                
                                 
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Country  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Country'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'Country', 'id' => 'Country', 'value'=>$edit_hoteles[0]['Country'], 'placeholder' => 'Country', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>  
                                
                                
                                
                                   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Description </label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Description'); ?></span>
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
                                        $data = array('name'  => 'Overview', 'id' => 'Overview','value'=>$edit_hoteles[0]['Overview'] ,  'placeholder' => 'Overview', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
							   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Facilities / Amenities </label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('facilities_amenities'); ?></span>
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
                                        $data = array('name'  => 'facilities_amenities', 'id' => 'facilities_amenities','value'=>$edit_hoteles[0]['facilities_amenities'] ,  'placeholder' => 'Facilities / Amenities', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
							   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Activities </label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('activities'); ?></span>
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
                                        $data = array('name'  => 'activities', 'id' => 'activities','value'=>$edit_hoteles[0]['activities'] ,  'placeholder' => 'Activities', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
							   <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Hotel Property</label>
		                			<div class="col-md-8 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('hotel_property'); ?></span>
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
                                        $data = array('name'  => 'hotel_property', 'id' => 'hotel_property','value'=>$edit_hoteles[0]['hotel_property'] ,  'placeholder' => 'Hotel Property', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
							   
							      <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Home Image(345 * 445) </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'HeaderImage',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Current Header Image </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                         <?php
											  if($edit_hoteles[0]['HeaderImage']!='') { ?>
                                               <img src="<?php echo base_url('uploads/hotel/'.$edit_hoteles[0]['HeaderImage']) ?>" width="200px"> <br>
											  <?php } else { ?>
                                               Image does not exist
                                              <?php } ?>
                              <p>&nbsp;</p>
                                      </div>
		                		</div>
                               
                               
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Small Image(277 * 150) </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'SmallImage[]',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Current Small Image </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                         <?php
											  if($edit_hoteles[0]['SmallImage']!='') { ?>
                                               <img src="<?php echo base_url('uploads/hotel/'.$edit_hoteles[0]['SmallImage']) ?>" width="200px"> <br>
											  <?php } else { ?>
                                               Image does not exist
                                              <?php } ?>
                              <p>&nbsp;</p>
                                      </div>
		                		</div>
                                
                                
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Big Image (Header) (1950 * 500)</span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                          <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'SmallImage[]',  'class'=>"form-control margin_bottom");
                                            echo form_upload($data);
                                          ?>
                                      </div>
		                		</div>
                                
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Current Big Image </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                         	<?php
											  if($edit_hoteles[0]['BigImage']!='') { ?>
                                               <img src="<?php echo base_url('uploads/hotel/'.$edit_hoteles[0]['BigImage']) ?>" width="200px"> <br>
											  <?php } else { ?>
                                               Image does not exist
                                              <?php } ?>
                             				 <p>&nbsp;</p>
                                      	</div>
										
		                		</div>
								
								<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Hotel Slider Image (924 X 325) </span>
									</label>
		                			<div class="col-md-5 form-group padding_opx">
										<?php
										// ------------------------------ Login Id form open ---------------------------------
										$data = array('name'  => 'hotel_image[]',  'class'=>"form-control margin_bottom");
										echo form_upload($data);
										?>
                                    </div>                                      
									<div class="col-md-1 "> 
										<a href="javascript:void(0)" class="btn btn-success addMore"><span class="glyphicon glyphicon glyphicon-plus" aria-hidden="true"></span> Add</a>
									</div>
		                		</div>

								<div class="col-md-12 fieldGroupCopy" style="display: none;">
		                			<div class="col-md-2 text-left padding_opx">
		                				<span> Hotel Slider Image  </span>
		                			</div>
		                		  	<div class="col-md-5 form-group padding_opx">

									<?php
									// ------------------------------ Login Id form open ---------------------------------
									$data = array('name'  => 'hotel_image[]',  'class'=>"form-control margin_bottom");
									echo form_upload($data);
                            		?>
									</div>
									<div class="col-md-1 "> 
										<a href="javascript:void(0)" class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
									</div>
								</div>

								<div class="row">
                                 <div class="col-lg-12  fieldGroup">
                                  
                                  </div>
                            	</div>

								<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span> Current Hotel Slider Images </span></label>
									
		                			    <div class="col-md-5 form-group padding_opx">
										<?php // echo "<pre>"; print_r($hotelmoreImages); ?>
										<?php foreach ($hotelmoreImages as $key => $hotelImage) {  ?>
                                         	<?php
											  if($hotelImage['hotel_image']!='') { ?>
                                               <img src="<?php echo base_url('uploads/hotel/'.$hotelImage['hotel_image']) ?>" width="200px">
												
									<!--	<a href="javascript:void(0)" style="margin: -40px 0px 0px 70px;"  class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span> Remove</a>
										-->
										  <a href="javascript:void(0)" style="margin: -40px 0px 0px 70px;"  onClick="onRemove3(<?php echo $edit_hoteles[0]['HotelId']; ?>,<?php echo $hotelImage['id']; ?>)" class="btn btn-danger remove"><span class="glyphicon glyphicon glyphicon-remove" aria-hidden="true"></span>Remove</a>
									
											   <br>
											  <?php } else { ?>
                                               Image does not exist
                                              <?php } ?>
                             				 <p>&nbsp;</p>
											  <?php } ?>
                                      	</div>
										
										
									
		                		</div>
                                
                                
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">
		                				<span>Select Facilities </span></label>
		                			    <div class="col-md-5 form-group padding_opx">
                                        
                                   <?php
							
								    foreach($hotel_facilities as $fh_val)
											 {  
											        
											    ?>
                                                    <div class="col-md-6 form-group padding_opx">
                                                   <?php 
								    if(in_array($fh_val['FId'], $edit_hotel_facilities))
										  { 
													$data = array
														(
															'name'          => 'HotelFacilities[]',
															'value'         => @$fh_val['FId'] ,
															'id'            => 'HotelFacilities',
														    'checked '     => true,
													  	    'style'         => 'margin:10px'
														);
														
											  }
											 else
											  {
											           $data = array
														(
															'name'          => 'HotelFacilities[]',
															'value'         => @$fh_val['FId'] ,
															'id'            => 'HotelFacilities',
															'style'         => 'margin:10px'
														);
											  } 
														
														echo form_checkbox($data);
														echo $fh_val['Title'] 
													  ?>
                                                        </div>
                                            <?php } ?>  
                                            
                                            <p>&nbsp;</p>      
                                          
                                      </div>
		                		</div>

								<!-- <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Similar Hotels</label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php //echo form_error('hotel_similar'); ?></span>
                                   <?php

											// unset($options);									
									        // $options['']='Select Similar Hotels ';
											// foreach($hotelSimilarList as $val)
										    //    {
										    //    	//print_r($val);
											// 	   $options[$val['HotelId']] = $val['HotelName'];
											//    }		
											//  $selected=$edit_hoteles[0]['hotel_similar'];	
										    //  echo form_multiselect('hotel_similar[]', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               	</div> -->

								   <?php //echo "<pre>"; print_r($edit_hotel_similar); die; ?>

								<div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Select Similar Hotels</label>
		                			<div class="col-md-5 form-group padding_opx">
                                          <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('hotel_similar'); ?></span>
											
										<select name="hotel_similar[]" multiple>

											<?php foreach ($hotelSimilarList as $key => $hotelValue) { ?>
												
												<option value="<?php echo $hotelValue['HotelId']; ?>" <?php  if(in_array($hotelValue['HotelId'], $edit_hotel_similar)){ echo "selected"; }
										   ?> ><?php echo $hotelValue['HotelName']; ?></option>
												
											<?php } ?>
												
										</select>

									</div>
								</div> 
                                
								<div class="col-md-12 padding_opx">
									<label class="col-md-2 text-left padding_opx">
									<span> You Tube Video Link </span></label>
									<div class="col-md-5 form-group padding_opx">
										<span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('youtube_video'); ?></span>
										<?php
											$data = array('name'  => 'youtube_video', 'id' => 'youtube_video', 'value'=>$edit_hoteles[0]['youtube_video'] , 'placeholder' => 'You Tube Video Link', 'class'=>"form-control margin_bottom");
											echo form_input($data);
										?>
									</div>
								</div>
                              
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx">Sort Order </label>
		                			<div class="col-md-2 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Description'); ?></span>
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
                                        $data = array('name'  => 'SortOrder', 'id' => 'SortOrder','value'=>$edit_hoteles[0]['SortOrder'] ,  'placeholder' => 'Sort Order', 'class'=>"form-control margin_bottom");
                                         echo form_input($data);
                                    ?>
                               
		                		  </div>
                               </div>  
                                                        
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-2 text-left padding_opx"> Status </label>
		                			<div class="col-md-2 form-group padding_opx">
                                   <?php
								     // ------------------------------ adm_status form  ---------------------------------
											$options = array
											(
										    	'Y'         => 'Active',
											    'N'           => 'Inactive',
											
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
										
										 $data = array('id'  => $edit_hoteles[0]['HotelId']);
											echo form_hidden($data);
                                        //-------------------------------------------------------------------------------------------------------------------			
                                        $data = array('name'  => 'smt_enter', 'value' => 'Submit',   'class'=>"btn btn-primary");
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
	
<script>
	
function onRemove3(edit_id,images_id)
   {
   	  window.location.href = "<?php echo base_url('admin/hoteles/hotelesdelete')?>?id=" + edit_id + '&images_id=' + images_id ;	
  } 
  
  
</script>

</body>
</html>