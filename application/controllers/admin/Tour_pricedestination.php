<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_pricedestination extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- Edit  funnctin edit record  ------------------------------	
// ------------------------------- Edit  funnctin edit record  ------------------------------	
// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
   
	       $this->load->model("admin/Tour_pricedestinationmanage")  ;
		   if($this->input->post('flag')=='yes') 
		   {
	       	//$this->load->library('form_validation');
		
			$TourId_1=$this->input->post('TourId');
			/*if($this->form_validation->run() == true) 
			{*/
			  	//error_reporting(0);
			 
				$data=$_POST;
				unset($data['flag']);
				unset($data['smt_enter']);
				unset($data['smt_enter_nxt']);
				unset($data['TourId']);
				unset($data['locationsId']);
	
				 //---------------------------Tour location add --------------------------   
					
			   $locationsIdArr= $this->input->post('locationsId');
			   $this->Tour_pricedestinationmanage->tours_location_insert($locationsIdArr,$TourId_1);
						   
				//---------------------------Tour location add --------------------------   	
					
			  $this->Tour_pricedestinationmanage->pricedestination_edit_data($data, $TourId_1);
				if($this->input->post('smt_enter')!='')
				  {
					$this->session->set_flashdata('generalinfo', 'Records updated successfully');
					redirect(base_url('admin/tour_pricedestination/edit?TourId='.$TourId_1));
				  } 
				 else
				  {
					 redirect(base_url('admin/tour_itinerary/edit?TourId='.$TourId_1));   
				  } 

			 /*  }
			 else
			  {   
					$TourId=$this->input->get('TourId');
					$data['edit_pricedestination']=$this->Tour_pricedestinationmanage->pricedestination_edit($TourId);
					
					$data['tour_resion_dropdown']=$this->Tour_pricedestinationmanage->resion_dropdown();
					$data['tour_location_dropdown']=$this->Tour_pricedestinationmanage->location_dropdown();
					$data['tour_buses_associated']=$this->Tour_pricedestinationmanage->get_busestype($TourId);
					$data['tour_accomadtion_faretype']=$this->Tour_pricedestinationmanage->get_accomadtion_faretype();
					$data['tours_location']=$this->Tour_pricedestinationmanage->tours_location_edit($TourId);
					//$data['TourType']=$TourType;
					 
					$this->load->view('admin/tourpricedestination_add',$data);					 
		 		} 	  
					  */
		     }
	      else
		    {
		         $TourId=$this->input->get('TourId');
		 	     $data['edit_pricedestination']=$this->Tour_pricedestinationmanage->pricedestination_edit($TourId);
				// $IsSingleDay=$data['edit_pricedestination'][0]['TotalNight'];
				 //$TourType=$data['edit_pricedestination'][0]['TourType']; 
				 $data['tour_resion_dropdown']=$this->Tour_pricedestinationmanage->resion_dropdown();
				 $data['tour_location_dropdown']=$this->Tour_pricedestinationmanage->location_dropdown();
				 $data['tour_buses_associated']=$this->Tour_pricedestinationmanage->get_busestype($TourId);
				 $data['tour_accomadtion_faretype']=$this->Tour_pricedestinationmanage->get_accomadtion_faretype();
				 $data['tours_location']=$this->Tour_pricedestinationmanage->tours_location_edit($TourId);
				 //$data['TourType']=$TourType;
				
				 $this->load->view('admin/tourpricedestination_add',$data);
	      }	
    }  
}

?>
