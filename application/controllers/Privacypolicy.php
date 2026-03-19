<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Privacypolicy extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load privacypolicy model --------------------		
		      $this->load->model('Privacypolicy_page') ;
			  $data['privacyPolicy']=$this->Privacypolicy_page->privacypolicy_data();
			  $this->load->view('Privacy_policy',$data);
	  }
	
}

?>
