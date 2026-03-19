<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Useragreement extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load useragreement model --------------------		
		      $this->load->model('Useragreement_page') ;
			  $data['useragreements']=$this->Useragreement_page->useragreement_data();
			  $this->load->view('User_agreement',$data);
	  }
	
}

?>
