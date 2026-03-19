<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

	public function view()
	  {
	  
	  	//$data=$this->comman_data();
		$this->load->model('admin/Contact_manage');
		$data['contact_list'] = $this->Contact_manage->contact_list();
		//echo "hi"; die;
	   	$this->load->view('admin/contact_view',$data);
	 	  
	  }
	  
	  
       public function bulk_action()
	     {
		     
		$this->load->model('admin/Contact_manage');
		       // ------------------------------- Bulk Action  delete  ------------------------------		  	 
				if($this->input->post('Delete')=='Delete')
				    {
					   //----------------------------------------------   
					     $delete_id=$this->input->post('bb');
						 if(count($delete_id)>0)
						  {
						        $id_str=implode(",",$delete_id);
								$this->load->model('admin/Contact_manage');
								$delete_sussess=$this->Contact_manage->users_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('clients', 'Records deleted successfully');
									   redirect(base_url('admin/contact/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('clients', 'Nothing to delete');
									   redirect(base_url('admin/contact/view'));
						   }			 
					   
					}
					
		 }

 }

?>
