<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_infodetail extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/tour_infodetail_manage");		  

			if($this->input->post('flag')=='yes') 
			{
	   
				$data=$_POST;
				
				$data_box=$data['info_detail_id'];
				$Tour_id=$data['tour_id'];
				

				
				$this->tour_infodetail_manage->insert_info($data_box,$Tour_id);
			
				//$this->session->set_flashdata('Tour Info', 'Records updated successfully');
				
				//redirect(base_url('admin/Tour_infodetail/edit?TourId='.$this->input->post('tour_id'))); 
				
				 if($this->input->post('smt_enter')!='')
				  {
				   $this->session->set_flashdata('Tour Info', 'Records updated successfully');
				   redirect(base_url('admin/Tour_infodetail/edit?TourId='.$this->input->post('tour_id')));
				  } 
				 else
				  {
					  redirect(base_url('admin/Tour_quotedetial/edit?TourId='.$this->input->post('tour_id')));
				  } 	
						
		  
			}
			else
			 {
			   $TourId=$this->input->get('TourId');
				$this->load->model("admin/tour_infodetail_manage")  ;
			  
			   $data['TourId']=$TourId;
			   $data['all_info_detail']=$this->tour_infodetail_manage->all_info_details();
			   $data['impo_info_detail']=$this->tour_infodetail_manage->impo_info_detail();
			   $data['allTourInfoDetail']=$this->tour_infodetail_manage->allTourInfoDetail($TourId);
			   $this->load->view('admin/tour_infodetails_add',$data);
		
			 }	
		   
		    
	
   }  


	  
	
 }

?>
