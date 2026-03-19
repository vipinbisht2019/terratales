<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Glimpsesofindia extends User_controller 
{
	/*
   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load Glimpsesofindia --------------------	

		      $this->load->model('Glimpsesofindia_page') ;
			  $data['glimpsesofindia']=$this->Glimpsesofindia_page->glimpsesofindia_datas();
			  $this->load->view('glimpsesofindia',$data);
	  }
	  */
	  
	   public function lists()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load glimpsesofindia --------------------	
				
				$url = $this->uri->segment(3);
				
				$urlNew='lists/'.$url;
			//	echo $url; 
			//  die;			
			//	$data['glimpsesofindia_url']=$urlNew;
			
		      $this->load->model('Glimpsesofindia_page') ;
			  $data['glimpsesofindia']=$this->Glimpsesofindia_page->glimpsesofindia_data($urlNew);			 					  
			  $data['glimpsesofindia_smallGallery']=$this->Glimpsesofindia_page->glimpsesofindia_gallery($urlNew);			  
			  
			  $this->load->view('glimpsesofindia_view',$data);
	  }
	  
	  
	
}

?>
