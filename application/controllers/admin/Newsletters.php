<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Newsletters extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function view()
	  {
		       $this->load->model('admin/Newsletters_manage');
			   $data['newsletters']=$this->Newsletters_manage->news_view();
		       $this->load->view('admin/newsletter_view',$data);
	 	  
	  }
	  
	  public function delete()
	  {
			$this->load->model('admin/Newsletters_manage');
			$id=$this->input->get('id');
			$delete_sussess=$this->Newsletters_manage->news_delete($id)  ; 
		    if($delete_sussess==1)	
		     {			
			    $this->session->set_flashdata('NewsLetter', 'Records deleted successfully');
		        redirect(base_url('admin/newsletters/view'));
		     }	
	        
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
						        
								$this->load->model('admin/Newsletters_manage');
								foreach($delete_id as $id_str)
								 {
								   $delete_sussess=$this->Newsletters_manage->admin_delete_bulk($delete_id);
								 }
								 $this->session->set_flashdata('Newsletters', 'Records deleted successfully');
								 redirect(base_url('admin/newsletters/view'));
							}
						  else
						    {
								   $this->session->set_flashdata('newsletters', 'Nothing to delete');
								   redirect(base_url('admin/newsletters/view'));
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
								$this->load->model('admin/Newsletters_manage');
								$data['Status']='N';
								$delete_sussess=$this->Newsletters_manage->admin_deactivate_bulk($id,$data);
											
									   $this->session->set_flashdata('newsletters', 'Records deactivate successfully');
									   redirect(base_url('admin/newsletters/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('newsletters', 'Nothing to activate');
									   redirect(base_url('admin/newsletters/view'));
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
