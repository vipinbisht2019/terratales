<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_hotels extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 


// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
    
	      $this->load->model("employee/Tour_hotelsmanage")  ;
		  if($this->input->post('flag')=='yes') 
		     {
		
			//print_r($_FILES['SmallImage']); die;
			        	$TourId=$this->input->post('TourId');
			            $this->Tour_hotelsmanage->tour_hotels_delete($TourId);
			            $HotelId=$this->input->post('HotelId');
						$HotelsName=$this->input->post('HotelsName');
						$Description=$this->input->post('Description');
						$ItenaryDay=$this->input->post('ItenaryDay');
						$AccommodationType=$this->input->post('AccommodationType');
					    for($ii=0;$ii<count($HotelId);$ii++)
						   {
						   		
						            $data=array();
									$data['HotelId']=$HotelId[$ii];
						   			$data['HotelsName']=$HotelsName[$ii];
									$data['Description']=$Description[$ii];
									$data['SetNumber']=$ItenaryDay[$ii];
									$data['TourId']=$TourId;
									$data['AccommodationType']=$AccommodationType[$ii];
									//$data['Image']=$AccommodationType[$ii];
									
									 for($i = 0; $i <  count($_FILES['SmallImage']['name']); $i++) 
									{
										if($_FILES['SmallImage']['name'][$i]!= '')
											{
												$config['upload_path'] = './uploads/tourimage/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$this->load->library('upload', $config);
												
													$_FILES['userfile']['name']     = $_FILES['SmallImage']['name'][$i];
													$_FILES['userfile']['type']     = $_FILES['SmallImage']['type'][$i];
													$_FILES['userfile']['tmp_name'] = $_FILES['SmallImage']['tmp_name'][$i];
													$_FILES['userfile']['error']    = $_FILES['SmallImage']['error'][$i];
													$_FILES['userfile']['size']     = $_FILES['SmallImage']['size'][$i];
												
												
												$field_name = "userfile";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  if($i==0)
														    {
														      @array_push($data['Image']=$uploadfile1,$uploadfile1);
															}
														  else
														   {
														       @array_push($data_2[$i-1]['ImageName']=$uploadfile1,$uploadfile1);
														   } 	   
													 } 
											 }
									   }
									   
									 
									// print_r($data); die;
									
						            $this->Tour_hotelsmanage->tour_hotels_add($data);
						   }
							
							 if($this->input->post('smt_enter')!='')
								      {
									     $this->session->set_flashdata('generalinfo', 'Records updated successfully');
								         redirect(base_url('employee/tour_generalinfo/view'));
									  } 
									 else
									  {
									     redirect(base_url('employee/tour_sightseeing/edit?TourId='.$TourId));
									  }
									  
							
									  
					 }
				   else
					 {
		  			   
						$TourId=$this->input->get('TourId');
						$data['TourId']=$TourId;
					//	$data['tour_hotels']=$this->Tour_hotelsmanage->tour_hotel($TourId);
						$data['itinerary_night']=$this->Tour_hotelsmanage->tour_itinerary_hotel($TourId);
						$data['hotel_detail']=$this->Tour_hotelsmanage->tour_hotel_edit($TourId);
						$this->load->view('employee/tour_hotels_add',$data);
					    //echo"---------------------------- hotel add -----------------------------------------------------";
			   }	
   }  

	  
	
 }

?>
