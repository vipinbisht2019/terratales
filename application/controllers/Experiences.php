<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Experiences extends User_controller 
{
	/*
   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load Experiences --------------------	

		      $this->load->model('Experiences_page') ;
			  $data['experiences']=$this->Experiences_page->experiences_datas();
			  $this->load->view('experiences',$data);
	  }
	  */
	  
	   public function lists()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load Experiences --------------------	
				
				$exp_url = $this->uri->segment(3);
				
				$exp_urlNew='lists/'.$exp_url;
			//	echo $exp_url; 
			//	die;			
				$data['experience_url']=$exp_urlNew;
			
		      $this->load->model('Experiences_page') ;
			  $data['experiences']=$this->Experiences_page->experiences_data($exp_urlNew);			 					  
			  $data['experiences_smallGallery']=$this->Experiences_page->experiences_gallery($exp_urlNew);			  
			  
			  $this->load->view('experiences',$data);
	  }
	  
	  
	
}

?>
