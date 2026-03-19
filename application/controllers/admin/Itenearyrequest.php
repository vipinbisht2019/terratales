<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Itenearyrequest extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

	public function view()
	  {
	  
	  	//$data=$this->comman_data();
		$this->load->model('admin/Itenearyrequest_manage');
		$data['Itenearyrequest_list'] = $this->Itenearyrequest_manage->Itenearyrequest_list();
		//echo "hi"; die;
	   	$this->load->view('admin/iteneary_request',$data);
	 	  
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
						        
								$this->load->model('admin/Itenearyrequest_manage');
								foreach($delete_id as $id_str)
								 {
								   $delete_sussess=$this->Itenearyrequest_manage->admin_delete_bulk($delete_id);
								 }
								 $this->session->set_flashdata('Itenearyrequest', 'Records deleted successfully');
								 redirect(base_url('admin/itenearyrequest/view'));
							}
						  else
						    {
								   $this->session->set_flashdata('Itenearyrequest', 'Nothing to delete');
								   redirect(base_url('admin/itenearyrequest/view'));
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
								$this->load->model('admin/Itenearyrequest_manage');
								$data['Status']='N';
								$delete_sussess=$this->Itenearyrequest_manage->admin_deactivate_bulk($id,$data);
											
									   $this->session->set_flashdata('Itenearyrequest', 'Records deactivate successfully');
									   redirect(base_url('admin/itenearyrequest/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('Itenearyrequest', 'Nothing to activate');
									   redirect(base_url('admin/itenearyrequest/view'));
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
								$this->load->model('admin/Newsletters_manage');
								$data['Status']='Y';
								$delete_sussess=$this->Newsletters_manage->admin_activate_bulk($id,$data);
											
									   $this->session->set_flashdata('newsletters', 'Records activated successfully');
									   redirect(base_url('admin/newsletters/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('newsletters', 'Nothing to activate');
									   redirect(base_url('admin/newsletters/view'));
						   }			 
					}
		
		  } 

 }

?>
