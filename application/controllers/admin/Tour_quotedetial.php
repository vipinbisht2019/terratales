<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tour_quotedetial extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/Tour_quotedetail_manage")  ;
		   
		  
		   
		   
		   if($this->input->post('flag')=='yes') 
		     {
					
		 			//print_r($_POST); die;
					$TourId=$this->input->post('tour_id');
					$data['tour_id'] = $TourId;
				  	$data['quotes_head']=$this->input->post('quotes_head');
				  	$data['departures']=$this->input->post('departures');
					$data['sortorder']=$this->input->post('sortorder');
					//$data['quotes_type']=$this->input->post('quotes_type');
					

					$available=$this->Tour_quotedetail_manage->find_tuples($TourId);
					if($available)
					{
						$this->Tour_quotedetail_manage->tour_quotes_update($data,$TourId);
						$this->session->set_flashdata('Quotes Details', 'Records added successfully');	
					 	redirect(base_url('admin/Tour_quotedetial/edit?TourId='.$TourId)); //TourId='.$TourId
					}
					else
					{
						$this->Tour_quotedetail_manage->tour_quotes_add($data);
						$this->session->set_flashdata('Quotes Details', 'Records added successfully');	
					    redirect(base_url('admin/Tour_quotedetial/edit?TourId='.$TourId)); //TourId='.$TourId
					}
					
					 
					
				
					  $this->session->set_flashdata('Quotes Details', 'Records added successfully');	
					  redirect(base_url('admin/Tour_quotedetial/edit?TourId='.$TourId)); //TourId='.$TourId
				  
					  
		      }
	        else
		     {
					$TourId=$this->input->get('TourId');
					$data['TourId']=$TourId;
					 $data['edit_infodetail']=$this->Tour_quotedetail_manage->tour_quotes_edit($TourId);
					 $this->load->view('admin/tour_quotes_add',$data);
				
			 }
		   
		    
	
   }  


	  
	
 }

?>
