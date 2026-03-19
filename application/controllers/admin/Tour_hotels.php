<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_hotels extends MY_Controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 


// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
    
	      $this->load->model("admin/Tour_hotelsmanage")  ;
		  if($this->input->post('flag')=='yes') 
		     {
						
		     	//	print_r($_POST); die;
			        	$TourId=$this->input->post('TourId');
			            $this->Tour_hotelsmanage->tour_hotels_delete($TourId);
						$HotelsName=$this->input->post('HotelsName');
						$HotelsWebUrl=$this->input->post('hotelweburl');
						$ItenaryDay=$this->input->post('ItenaryDay');
						$Image=$this->input->post('Image'); 
						
					    for($ii=0;$ii<count($HotelsName);$ii++)
						   {
						            $data=array();
									
						   			$data['HotelsName']=$HotelsName[$ii];
									$data['hotelweburl']=$HotelsWebUrl[$ii];									
									$data['TourId']=$TourId;
									$totalImageToUpload=$_FILES['SmallImage']['name'][$ii];
									
									
									 for($i=0;$i<count($totalImageToUpload);$i++)
								      {
										
										if($_FILES['SmallImage']['name'][$ii][$i]!= '')
											{
												$config['upload_path'] = './uploads/tourimage/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$this->load->library('upload', $config);
													$_FILES['userfile']['name']     = $_FILES['SmallImage']['name'][$ii][$i];
													$_FILES['userfile']['type']     = $_FILES['SmallImage']['type'][$ii][$i];
													$_FILES['userfile']['tmp_name'] = $_FILES['SmallImage']['tmp_name'][$ii][$i];
													$_FILES['userfile']['error']    = $_FILES['SmallImage']['error'][$ii][$i];
													$_FILES['userfile']['size']     = $_FILES['SmallImage']['size'][$ii][$i];
												
												
												$field_name = "userfile";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														if($i==0)
														    {
														      @array_push($data['Image']=$uploadfile1,$uploadfile1);
															}
														
													 } 
											 }
											else
											 {
											         $uploadfile1=$Image[$ii][$i];
													 if($uploadfile1!='')
													     {
											   
															if($i==0)
														    {
																	  @array_push($data['Image']=$uploadfile1,$uploadfile1);
																}
														 }				   
											 
											 } 
											 
									//------------------------------------ END Upload ---------------------------------------------------
									    }
									//print_r($data);die;
						            $this->Tour_hotelsmanage->tour_hotels_add($data);
						   }
							
							 if($this->input->post('smt_enter')!='')
								      {
									     $this->session->set_flashdata('generalinfo', 'Records updated successfully');
								         redirect(base_url('admin/tour_hotels/edit?TourId='.$TourId));
									  } 
									 else
									  {
									     redirect(base_url('admin/tour_infodetail/edit?TourId='.$TourId));
									  } 		
									  
					 }
				   else
					 {
		  			   
						$TourId=$this->input->get('TourId');
						$data['TourId']=$TourId;					
						$data['itinerary_night']=$this->Tour_hotelsmanage->tour_itinerary_hotel($TourId);
						$data['hotel_detail']=$this->Tour_hotelsmanage->tour_hotel_edit($TourId);
						$this->load->view('admin/tour_hotels_add',$data);
					   
			   		}	
   }  

	  
	
 }

?>
