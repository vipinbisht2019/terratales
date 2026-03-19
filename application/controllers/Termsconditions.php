<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Termsconditions extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load privacypolicy model --------------------		
		      $this->load->model('Termsconditions_page') ;
			  $data['TermsConditions']=$this->Termsconditions_page->termsconditions_data();
			  $this->load->view('term_conditions',$data);
	  }
	
}

?>
