<!doctype html>
<html lang="en">
<head>
<title>Leads Modify</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
<?php include('top.inc.php') ?>

<script type="text/javascript" src="<?php echo base_url('assets/tinymce/tinymce.min.js') ?>"></script>
<script type="text/javascript">
tinymce.init({
    selector: "#Description",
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
							<h3 class="panel-title title_h3"><b><i class="lnr lnr-arrow-right-circle" aria-hidden="true"></i>  Leads Modify</b></h3>
						</div>

						     <div class="col-md-6 padding_opx">
								  <a href="<?php echo base_url('admin/leads/view'); ?>" class="btn btn-primary btn-primary1 pull-right margin_bottom">Return Back</a>
						</div>
					</div>
				</div>
         

			<div class="panel">

				<div class="panel-body">

<!-- Html ##################################################### -->

                   <div class="col-md-12 col-xs-12 margin_top">
                   
                                  <?php
                                    if($error = $this->session->flashdata('leads')){  ?>
                                    
                                      <div class="alert alert-danger alert-dismissable">
                                          <?= $error ?>
                                      </div>
                                    
                                    <?php        
                                      }
                          
							
							          // ------------------------------ admin form open ---------------------------------
										$attributes = array('class' => 'form-auth-small form-inline', 'name'=>'form1', 'id' => 'form1');
										echo form_open_multipart('admin/leads/edit', $attributes);
							    
											$birthDateArr=explode("-", $edit_leads[0]['DateBirth']); 
											$birthDateStr=$birthDateArr['2']."-".$birthDateArr['1']."-".$birthDateArr['0'];
											
											$AnnivDateArr=explode("-", $edit_leads[0]['AnniversaryDate']);    
											$AnnivDateArrStr=$AnnivDateArr['2']."-".$AnnivDateArr['1']."-".$AnnivDateArr['0'];
											$travelDateArr=explode("-", $edit_leads[0]['TravelDate']);    
											$travelDateArrStr=$travelDateArr['2']."-".$travelDateArr['1']."-".$travelDateArr['0'];
											
											
								 ?>
		                		
                        
                         <div class="col-md-12 padding_opx">
                            <label class="col-md-3 text-left padding_opx">
                                <span> Customer / Traveller Name  * </span></label>
                               <div class="col-md-5 form-group padding_opx">
                                <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Name'); ?></span>
                               <?php
                                  // ------------------------------ Login Id form open ---------------------------------
       $data = array('name'  => 'Name', 'id' => 'Name', 'value'=>$edit_leads[0]['Name'], 'placeholder' => 'Customer / Traveller Name', 'class'=>"form-control margin_bottom");
         echo form_input($data);
                                ?>
                              </div>
                        </div>
                        
                         <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span> Customer / Traveller E-Mail ID * </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Email'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'Email', 'id' => 'Email', 'value'=>$edit_leads[0]['Email'], 'placeholder' => 'Customer / Traveller E-Mail ID', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                      </div>
		                		</div>
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span>Customer / Traveller Contact Number * </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('ContactNumber'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'ContactNumber', 'id' => 'ContactNumber', 'value'=>$edit_leads[0]['ContactNumber'], 'placeholder' => 'Customer / Traveller Contact Number', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                      </div>
		                		</div>
                                
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span>Travel Date * </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TravelDate'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
             $data = array('name'  => 'TravelDate', 'id' => 'datepicker3', 'value'=>$travelDateArrStr, 'placeholder' => 'Travel Date', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                      </div>
		                		</div>
                                
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span>Travel Location * </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TravelLocation'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
             $data = array('name'  => 'TravelLocation', 'id' => 'TravelLocation', 'value'=>$edit_leads[0]['TravelLocation'], 'placeholder' => 'Travel Location', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                      </div>
		                		</div>
                                
                                
                                
                                      
                                 
                                 
                                 
                          <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Category *</label>
		                			<div class="col-md-5 form-group padding_opx">
                                     <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('TravelTypeId'); ?></span>
                                   <?php
								
											unset($options);									
									        $options['']='Select Lead Category';
											foreach($leads_category as $val)
										       {
												    $options[$val['category_id']] = $val['category_name'];
												    
											   }		
											 $selected=$edit_leads[0]['TravelTypeId'];	
										     echo form_dropdown('TravelTypeId', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>    
                               
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Lead Type *</label>
		                			  <div class="col-md-5 form-group padding_opx"> 
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('LeadType'); ?></span>
                                   <?php
								
											unset($options);									
									        $options['']='Lead Type';
											$options['B2C']='B2C';
											$options['B2B']='B2B';
											
											$selected = $edit_leads[0]['LeadType'];	
											echo form_dropdown('LeadType', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>     
                               
                               
                                 
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Lead Source *</label>
		                			<div class="col-md-5 form-group padding_opx">
                                       <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('LeadSourseId'); ?></span>
                                   <?php
								
											unset($options);									
									        $options['']='Select Lead Source'; 
											foreach($leads_leadsource as $sval)
										       {
												    $options[$sval['Id']] = $sval['Title'];
												    
											   }
											  $selected = $edit_leads[0]['LeadSourseId'];	
										      echo form_dropdown('LeadSourseId', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>     
                               
                              
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span>Departure City </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('DepartureCity'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
             $data = array('name'  => 'DepartureCity', 'id' => 'DepartureCity', 'value'=>$edit_leads[0]['DepartureCity'], 'placeholder' => 'Departure City', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                      </div>
		                		</div> 
                   
                   
                   <div class="col-md-12 padding_opx">   
                    <hr> 
                   <label class="col-md-3 text-left padding_opx"></label>       
                        <label class="col-md-9 text-left padding_opx"> More Information (optional)</label> <br>
                         <hr>
                      	</div>      
                                  
                                
                                
                                   <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                			  <span>Budget </span></label>
		                			   <div class="col-md-3 form-group padding_opx">
                                       
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'BudgetAmount', 'id' => 'BudgetAmount', 'value'=>$edit_leads[0]['BudgetAmount'], 'placeholder' => 'Budget Amount', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>
                                     
                             <div class="col-md-5 form-group padding_opx">
                                   <?php
								
											unset($options);									
									        $options['P']='Per Person';
											$options['T']='Total';
											$selected=$edit_leads[0]['BudgetType'];
											echo form_dropdown('BudgetType', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                              </div>   
                              
                              
                                
                                
                                
                                    <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span>Total Travellers</span></label>
		                			    <div class="col-md-3 form-group padding_opx">
                                       
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
            $data = array('name'  => 'TotalAdult', 'id' => 'TotalAdult', 'value'=>$edit_leads[0]['TotalAdult'], 'placeholder' => 'Total Adult', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>
                                     
                                  <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
            $data = array('name'  => 'TotalChild', 'id' => 'TotalChild', 'value'=>$edit_leads[0]['TotalChild'], 'placeholder' => 'Total Child', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>
                                     
                                     
                                     <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
          $data = array('name'  => 'TotalInfant', 'id' => 'TotalInfant', 'value'=>$edit_leads[0]['TotalInfant'], 'placeholder' => 'Total Infant', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>   
                                     
		                		</div>                  
                                
                               
                             
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Meal Plan </label>
		                			<div class="col-md-5 form-group padding_opx">
                                   <?php
								
											unset($options);									
									        $options['']='Meal Plan';
											foreach($leads_mealplan as $mval)
										       {
												    $options[$mval['Id']] = $mval['Title'];
												    
											   }
											  $selected=$edit_leads[0]['MealPlanId'];  	 	
											echo form_dropdown('MealPlanId', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>   
                               
                               
                               <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Flight Status </label>
		                			<div class="col-md-5 form-group padding_opx">
                                   <?php
								
											unset($options);									
									        $options['']='Flight Status';
											foreach($leads_flight as $fval)
										       {
												    $options[$fval['Id']] = $fval['Title'];
												    
											   }
											 $selected=$edit_leads[0]['FlightStatusId'];  	
											echo form_dropdown('FlightStatusId', $options,$selected,'class="form-control margin_bottom"');
                                    ?>
		                		  </div>
                               </div>     
                               
                               
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Dates </label>
		                			
                                    <div class="col-md-3 form-group padding_opx">
                                       
                                       <?php 
									      // ------------------------------ Login Id form open ---------------------------------
            $data = array('name'  => 'DateBirth', 'id' => 'datepicker1', 'value'=>$birthDateStr, 'placeholder' => 'Date Birth', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>
                                     
                                  <div class="col-md-2 form-group padding_opx">
                                       
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
            $data = array('name'  => 'AnniversaryDate', 'id' => 'datepicker2', 'value'=>$AnnivDateArrStr, 'placeholder' => 'Anniversary Date', 'class'=>"form-control margin_bottom");
                 echo form_input($data);
                                        ?>
                                     </div>  
                                     
		                		 
                               </div>     
                                              
                                               

		                
                        
                        

                             <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">Customer Address </label>
		                			<div class="col-md-9 form-group padding_opx">
                                  
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
             $data = array('name'  => 'Address', 'id' => 'Address','value'=>$edit_leads[0]['Address'] ,  'placeholder' => 'Address', 'class'=>"form-control margin_bottom");
                                         echo form_input($data);
                                    ?>
                                   
		                		  </div>
                               </div>  
                               
                               
                                <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
		                				<span> Country  </span></label>
	                			  <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('Country'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
                       $data = array('name'  => 'Country', 'id' => 'Country', 'value'=>$edit_leads[0]['Country'], 'placeholder' => 'Country', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                  </div>
		                		</div> 
                                
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
	                				<span> State  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('State'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'State', 'id' => 'State', 'value'=>$edit_leads[0]['State'], 'placeholder' => 'State', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>   
		                		 
                                
                                
                                 <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">
	                				<span> City  </span></label>
		                			   <div class="col-md-5 form-group padding_opx">
                                        <span style="text-align:left; color:#FF0000; font-size:12px;";><?php echo form_error('City'); ?></span>
                                       <?php
									      // ------------------------------ Login Id form open ---------------------------------
               $data = array('name'  => 'City', 'id' => 'City', 'value'=>$edit_leads[0]['City'], 'placeholder' => 'City', 'class'=>"form-control margin_bottom");
                       echo form_input($data);
                                        ?>
                                      </div>
		                		</div>  
                                
                                
                          
                               
                                
                                
                                  <div class="col-md-12 padding_opx">
		                			<label class="col-md-3 text-left padding_opx">More Details</label>
		                			<div class="col-md-8 form-group padding_opx">
                                  
                                    <?php
								     // ------------------------------ adm address no Password form open ---------------------------------
             $data = array('name'  => 'Note', 'id' => 'Description','value'=>$edit_leads[0]['Note'] ,  'placeholder' => 'Note', 'class'=>"form-control margin_bottom");
                                         echo form_textarea($data);
                                    ?>
                                    <p>&nbsp;</p>
		                		  </div>
                               </div>  
                               
                                
                                
                                
                                
                                
                                  
                    
                               <div class="col-md-12 padding_opx">
                                 <label class="col-md-3 text-left padding_opx"></label>
                                  <div class="col-md-5 form-group padding_opx">

									<?php
                                            
                                        $data = array('flag'  => 'yes');
                                        echo form_hidden($data);
										//-------------------------------------------------------------------------------------------------------------------
										$data = array('id'  => $edit_leads[0]['LeadID'] );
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
	<link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<link rel="stylesheet" href="/resources/demos/style.css">
<script src="https://code.jquery.com/jquery-1.12.4.js"></script>
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>

<script>
	$(function() {
	$('#datepicker').datepicker('setDate', new Date());
		$( "#datepicker1" ).datepicker({
			dateFormat: "dd-mm-yy",
			//showOn: "both",
           // buttonImage: "images/calendar.gif",
			changeMonth: true,
            changeYear: true,
            buttonImageOnly: true
		});
	});
	
	$(function() {
		$( "#datepicker2" ).datepicker({
			dateFormat: "dd-mm-yy",
			//showOn: "both",
           // buttonImage: "images/calendar.gif",
			changeMonth: true,
            changeYear: true,
            buttonImageOnly: true
		});
	});
	
	$(function() {
		$( "#datepicker3" ).datepicker({
			dateFormat: "dd-mm-yy",
			//showOn: "both",
           // buttonImage: "images/calendar.gif",
			changeMonth: true,
            changeYear: true,
            buttonImageOnly: true
		});
	});
	
</script>


</body>
</html>