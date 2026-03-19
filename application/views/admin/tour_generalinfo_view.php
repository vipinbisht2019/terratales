<!doctype html>
<html lang="en">
 <head>
	<title>Tour General Info View</title>
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge,chrome=1">
	<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0">
     <?php include('top.inc.php') ?>
     <script language="JavaScript">
// Function to Select / DeSelect all the CheckBoxes........
// Function to Select / DeSelect all the CheckBoxes........
function checkall(objForm){
	len = objForm.elements.length;
	var i=0;
	for( i=0 ; i<len ; i++) {
		if (objForm.elements[i].type=='checkbox') {
			objForm.elements[i].checked=objForm.check_all.checked;
		}
	}
}
/////////////////////////////////////////////////
// Javascript Function Check that atlease one Checkbox is checked to delete..If no then alert with (Nothing to Delete) and If yes then (Are you sure you want to Delete) and then return true / false........
function confdel()
  {
			var fl = 0;
			for(i = 0; i < (document.form1.elements.length); i++)
			{
				if((document.form1.elements[i].type=="checkbox") && (document.form1.elements[i].checked==true))
				{
					fl = 1;
					break;
				}
			}
			if(fl == 1)
			{
				if(confirm("Are you sure you want to delete?"))
				{
					fl = 1;
				}
				else
				{
					fl = 0;
				}
			}
			else
			{
				alert("Nothing to delete.");
				fl = 0;
			}
			if(fl == 1)
			{
				return true;
			}
			else
			{
				return false;
			}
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
							<h3 class="panel-title title_h3"><strong> <i class="lnr lnr-arrow-right-circle" aria-hidden="true"></i>Tours View</strong></h3>
						</div>
						 <div class="col-md-6 padding_opx">
                            <a href="<?php echo base_url('admin/tour_generalinfo/add'); ?>" class="btn btn-primary btn-primary1 pull-right margin_bottom">Add Tour General Info</a>
                            
						 </div>
					</div>
				</div>


			<div class="panel">
		
                  
				<div class="panel-body">
                <div class="col-lg-12 col-xs-12" style="padding-top: 10px;"></div>
                 <div class="col-lg-12 col-xs-12" style="padding-top: 10px;"></div>
                
                <div class="col-lg-12 col-xs-12" style="border: 1px solid #eee; padding-top: 18px;">

						<?php 
							$attributes = array('name'=>'form1', 'id' => 'form1');
							echo form_open_multipart(base_url('admin/tour_generalinfo/search'), $attributes);
						?>
						<div class="col-lg-3 col-xs-12">
                            <div class="form-group">
                               <?php

									unset($options);									
									$options['']='Search By Locations';
									foreach($destinationList as $val)
									   {
										
										   $options[$val['locationsId']] = $val['locationsName'];
									   }		
										
											
									$selected=set_value('SerachOption');	
									echo form_dropdown('SerachOption', $options,$selected,'class="form-control margin_bottom"');
                                ?>   
                                 
                          </div>
                        </div>
                        
                       	<div class="col-lg-3 col-xs-12">
                            <div class="form-group">
                               <input type="text" name="Keyword" class="form-control"  value="<?php echo set_value('Keyword') ?>"  placeholder="Tour Name" style="height: 37px;">
                            </div>
                        </div>
						<div class="col-lg-3 col-xs-12">
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-block"> Search <i class="fa fa-search"></i> </button>
                            </div>
                        </div>
                        <div class="col-lg-3 col-xs-12">
                            <div class="form-group">
                                <a href="<?php echo base_url('admin/tour_generalinfo/view')?>"><button type="button" class="btn btn-primary btn-block"> Clear Search <i class="fa fa-reset"></i> </button></a>
                            </div>
                        </div>
						<?php   
							$data = array('flag'  => 'yes');
							echo form_hidden($data);
							echo form_close(); 
						?>				
		     		</div>
                
                      <div class="col-md-12 col-xs-12 margin_top">  <?php
                                    if($error = $this->session->flashdata('generalinfo')){  ?>
                                    
                                      <div class="alert alert-danger alert-dismissable">
                                          <?=$error ?>
                                      </div>
                                    
                                    <?php        
                                      }
									 
									 // echo"<pre>"; 
									  // print_r($generalinfo);
									 // echo"</pre>"; 
                                    ?>
                                    </div>
                  <?php                         
						  $attributes = array('class' => 'form-auth-small form-inline', 'name'=>'form1', 'id' => 'form1');
						  echo form_open_multipart('admin/tour_generalinfo/bulk_action', $attributes); 
					?>                                
						<span style="float:right; font-size:18px;"><b>Total Tours : </b><?php echo  count($generalinfo);?> </span>
					<table class="table table-bordered table_margin_top">
						<thead>
							<tr>
                               
                                <th>Tour Title </th>
                                <th> Duration</th>
                                <!-- <th>Rating</th> -->
                                <th>Sort Order</th>
                                <th>Image</th>
                            <!-- <th>Region</th> -->
                                <th>Location</th>
                                <!-- <th>Theam</th> -->
                                <th>Status </th>
                                <th></th>
                                <th><?php	$js = 'onClick="checkall(this.form)"'; echo form_checkbox('check_all', '1', false, $js); ?></th>
							</tr>
						</thead>
                        
						<tbody> 
                      
                 <?php 
				
					foreach($generalinfo as $val) 
					   {
					   
					  // print_r($val);
					   // var $css;
						@$css = ($css=='trOdd')?'success':'trOdd';
					       ?>   
							<tr class="<?php echo $css; ?>">
                            
                            
                                <td><?php echo $val['TourName'] ?></td>
                                <td><?php echo $val['NoofDay'] ?> Days /  <?php echo $val['NoofNight'] ?>  Nights</td>
                                <!-- <td><?php //echo $val['Rating'] ?></td> -->
                                <td><?php echo $val['SortOrder'] ?></td>
                                <td><?php if($val['homeimage']!='') { ?> <img src="<?php echo base_url('uploads/tourimage/'.$val['homeimage']) ?>" width="200px"><?php }  ?></td>
                            <!--    <td><?php // echo $val['RegionsName'] ?></td> -->
                                <td><?php  echo $val['locationsName'] ?></td>
                                <!-- <td><?php //echo $val['TheamsName'] ?></td> -->
                                <td><?php if($val['Status']=='Y') echo"Active"; else echo"Inactive"; ?></td>
							<td nowrap> 
                                  
                                  
                                  
    <a href="<?php echo base_url('admin/tour_generalinfo/edit')."?id=".$val['TourId'];  ?>"><img src="<?php echo base_url('assets/admin/images/icon-edit.gif') ?>"  title="Edit"></a> |
	
	  <a href="<?php  echo base_url('admin/gallary_images/view')."?id=".$val['TourId'];  ?>">
   <img src="<?php  echo base_url('assets/admin/images/add-icon.jpg') ?>" title="add gallery" alt="add gallary">
   
   </a> |
   
    <!-- <a href="<?php //echo base_url('admin/tour_tourdate/view')."?id=".$val['TourId'];  ?>"><img src="<?php //echo base_url('assets/admin/images/calendar.gif') ?>" title="Set Tour Date"></a> |
    
    <a onClick="return confirm('Are you sure you want to delete?');" href="<?php  //echo base_url('admin/tour_generalinfo/delete')."?id=".$val['TourId'] ?>"><img src="<?php //echo base_url('assets/admin/images/icon-delete.gif') ?>"  title="Delete"></a> | 
      <a href="<?php //echo base_url('admin/tour_seatsblock/view')."?id=".$val['TourId'];  ?>"><img src="<?php //echo base_url('assets/admin/images/no-icon.jpg') ?>"  title="Block Seats"></a>  -->
    


            
                      </td>
                 <td> 
                                  <?php
									      // ------------------------------ Login Id form open ---------------------------------
                                            $data = array('name'  => 'bb[]', 'id' => 'bb[]',   'value' =>$val['TourId'],  'checked'=> false, 'class'=>" margin_bottom" );
                                            echo form_checkbox($data);
                                          ?></td>
                      
                      
                                  
        </tr>
                            
					<?php } ?>		
                            
							
                            
						</tbody>
					</table>
                    
                        
						     
                    
 <div class="col-lg-12 col-xs-12" style="padding:0px;">      
                    
       <?php 
					
			$data = array('name'  => 'Activate', 'value' => 'Activate',  'style' => 'padding:1px 17px !important;', 'class'=>"btn btn-primary btn-primary1 pull-right margin_bottom");
			echo form_submit($data);
			
			$data = array('name'  => 'Deactivate', 'value' => 'Deactivate', 'style' => 'padding:1px 17px !important;' ,   'class'=>"btn btn-primary btn-primary1 pull-right margin_bottom");
			echo form_submit($data);
			
			$js = 'onClick="return confdel()"'; 
			
			$data = array('name'  => 'Delete', 'value' => 'Delete', 'style' => 'padding:1px 17px !important;',   'class'=>"btn btn-primary btn-primary1 pull-right margin_bottom");
			echo form_submit($data,'',$js);
			// ------------------------------ admin form open     confdel() ---------------------------------
			echo form_close(); 
		 ?>
   </div> 
                         <?php 
							      // ------------------------------ admin form open ---------------------------------
							               echo form_close(); 
							       ?>
            <div class="col-lg-12 col-xs-12" style="padding:0px;">  
                    
                        <?php     echo $this->pagination->create_links();  ?>  
                     </div>   
				</div>
			</div>
			<!-- END BASIC TABLE  -->

		</div>
					<!-- END OVERVIEW -->



				</div>
			</div>
			<!-- END MAIN CONTENT -->
		</div>
		
        
		<div class="clearfix"></div>
		
         <?php include('footer.inc.php') ?>	
	</div>
	

</body>
</html>