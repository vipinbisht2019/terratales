<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_us extends MY_controller
{
// ------------------------------------ check valid users -------------------------------------------------------------------
	function __construct()
	 { 
	   parent::__construct(); 
	   $this->valid_user(); 

	 } 
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function index()
		{
			echo "hotel about not working"; 
			die;
		//   $this->load->model('hotel/Hotelmanage');	   
		   
		//   $data['about']=$this->Hotelmanage->about_data();
		 //  $this->load->view('hotel/about_view',$data);
		   
		}
  
  }
  
?>