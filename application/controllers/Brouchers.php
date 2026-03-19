<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Brouchers extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	    
			   
			  $this->load->view('brouchers',$data);
	  }
	  
	 
	  
	 
}

?>
