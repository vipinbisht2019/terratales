<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Videoappointment extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

	public function view()
	  {
	  
	  	//$data=$this->comman_data();
		$this->load->model('admin/videoappointment_manage');
		$data['video_list'] = $this->videoappointment_manage->video_list();
		//echo "hi"; die;
	   	$this->load->view('admin/video_appointment',$data);
	 	  
	  }

 }

?>
