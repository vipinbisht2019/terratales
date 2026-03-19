<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class tailormadejourney extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

	public function view()
	  {
	  
	  	//$data=$this->comman_data();
		$this->load->model('admin/tailormadejourney_manage');
		$data['tailormade_list'] = $this->tailormadejourney_manage->tailormade_list();
		//echo "hi"; die;
	   	$this->load->view('admin/tailormade_journey',$data);
	 	  
	  }


	   public function bulk_action()
	     {
		     
		       // ------------------------------- Bulk Action  delete  ------------------------------		  	 
				if($this->input->post('Delete')=='Delete')
				    {
					   //----------------------------------------------   
					     $delete_id=$this->input->post('bb');
						 if(count($delete_id)>0)
						   {
						        
								$this->load->model('admin/tailormadejourney_manage');
								foreach($delete_id as $id_str)
								 {
								   $delete_sussess=$this->tailormadejourney_manage->admin_delete_bulk($delete_id);
								 }
								 $this->session->set_flashdata('Newsletters', 'Records deleted successfully');
								 redirect(base_url('admin/tailormadejourney/view'));
							}
						  else
						    {
								   $this->session->set_flashdata('newsletters', 'Nothing to delete');
								   redirect(base_url('admin/tailormadejourney/view'));
						    }			 
					   
					}
				  // ------------------------------- Bulk Action  deactivate   ------------------------------	 
				 if($this->input->post('Deactivate')=='Deactivate')
				    {
					   //-------------------------------------------------------------------------------
					     $id=$this->input->post('bb');
						 if(count($id)>0)
						  {
						        $id_str=implode(",",$id);
								$this->load->model('admin/tailormadejourney_manage');
								$data['Status']='N';
								$delete_sussess=$this->tailormadejourney_manage->admin_deactivate_bulk($id,$data);
											
									   $this->session->set_flashdata('newsletters', 'Records deactivate successfully');
									   redirect(base_url('admin/tailormadejourney/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('newsletters', 'Nothing to activate');
									   redirect(base_url('admin/tailormadejourney/view'));
						   }			 
					}
			  // ------------------------------- Bulk Action activate  ------------------------------			
				if($this->input->post('Activate')=='Activate')
				    {
					   //-------------------------------------------------------------------------------
					     $id=$this->input->post('bb');
						 if(count($id)>0)
						  {
						        echo $id_str=implode(",",$id);
								$this->load->model('admin/tailormadejourney_manage');
								$data['Status']='Y';
								$delete_sussess=$this->tailormadejourney_manage->admin_activate_bulk($id,$data);
											
									   $this->session->set_flashdata('newsletters', 'Records activated successfully');
									   redirect(base_url('admin/tailormadejourney/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('newsletters', 'Nothing to activate');
									   redirect(base_url('admin/tailormadejourney/view'));
						   }			 
					}
		
		  } 

 }

?>
