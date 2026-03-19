<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_itinerary extends MY_controller {

    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 		  
	public function edit()
   	{

		$this->load->model("admin/Tour_itinerarymanage")  ;
		if($this->input->post('flag')=='yes') 
		{
			
			error_reporting(0);
			$TourId=$this->input->post('TourId');
			$this->Tour_itinerarymanage->tour_itinerary_delete($TourId);
			$ItineraryTitle=$this->input->post('ItineraryTitle');
			$Description=$this->input->post('Description');
			$ItenaryDay=$this->input->post('ItenaryDay');					
			$Image=$this->input->post('Image'); 
	
			for($ii=0;$ii<count($ItineraryTitle);$ii++)
			{
				$data=array();
				$data['ItineraryTitle']=$ItineraryTitle[$ii];
				$data['Description']=$Description[$ii];
				$data['TourId']=$TourId;
				$data['ItenaryDay']=$ItenaryDay[$ii];
			
					$this->Tour_itinerarymanage->tour_itinerary_add($data);
			}
					
			if($this->input->post('smt_enter')!='')
			{
				$this->session->set_flashdata('generalinfo', 'Records updated successfully');
				redirect(base_url('admin/tour_itinerary/edit?TourId='.$this->input->post('TourId')));
			} 
			else
			{
				redirect(base_url('admin/tour_generalinfo/view'));
			} 			  
		}
		else
		{
		
			$TourId=$this->input->get('TourId');
			$data['TourId']=$TourId;
			$data['tour_no_day']=$this->Tour_itinerarymanage->tour_get_day($TourId);
			$data['itinerary_details']=$this->Tour_itinerarymanage->tour_itinerary_edit($TourId);
			$this->load->view('admin/tour_itinerary_add',$data);
			
		
		}	
   	}  

	  
	
 }

?>
