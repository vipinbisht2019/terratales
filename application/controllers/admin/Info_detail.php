<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Info_detail extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 

// ------------------------------- Edit  funnctin edit record  ------------------------------	
		public function view()
		   {

			       $this->load->model("admin/Info_detailmanager_Page");
			       $data['info_view']=$this->Info_detailmanager_Page->info_view();
				   $this->load->view('admin/info_detailmanager_view',$data);
		   	
			
		   }  
  	  // ------------------------------------------------------------------------------
   public function add()
   {
	       $this->load->model("admin/Info_detailmanager_Page");  

		   if($this->input->post('flag')=='yes') 
		     {
					
					
					
				  	$data['info_head']=$this->input->post('info_head');
				  	$data['description']=$this->input->post('description');
					$data['sortorder']=$this->input->post('sortorder');
					$data['info_category']=$this->input->post('info_type');
					$data['status']=$this->input->post('status');
					
					
					  $this->Info_detailmanager_Page->info_add($data);
					
					   $this->session->set_flashdata('generalinfo', 'Records added successfully');	
					   redirect(base_url('admin/Info_detail/view'));
				  
					  
		      }
	        else
		     {
					
					  $this->load->view('admin/info_detailmanager_add');
				
			 }
		   
		 
					
				
			 // }
		   
		    
	
   }  
  	  // ------------------------------------------------------------------------------
public function edit()
   {
	       $this->load->model("admin/Info_detailmanager_Page");
		   
		  //print_r($_POST); die;
		   
		   
		   if($this->input->post('flag')=='yes') 
		     {
					
					
					$id=$this->input->post('id');							  	
					
					$data['info_head']=$this->input->post('info_head');
				  	$data['description']=$this->input->post('description');
					$data['sortorder']=$this->input->post('sortorder');
					$data['info_category']=$this->input->post('info_type');
					$data['status']=$this->input->post('status');
					
					
					$this->Info_detailmanager_Page->info_edit_detail($data,$id);
					 
					
				
					   $this->session->set_flashdata('infodetail', 'Records Update successfully');	
					  redirect(base_url('admin/Info_detail/edit?id='.$id));
				  
					  
		      }
	        else
		     {
				$TourId=$this->input->get('id');
				$data['id']=$TourId;
				 $data['edit_infodetail']=$this->Info_detailmanager_Page->info_edit($TourId);
				 $this->load->view('admin/info_detailmanager_edit',$data);
				
			 }
		   
		    
	
   }  
   //------------------------------------------------------------------------------------------------
   public function delete()
	  {
			$this->load->model('admin/Info_detailmanager_Page');
			 $id=$this->input->get('id');
			$delete_sussess=$this->Info_detailmanager_Page->locations_delete($id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('Info details', 'Records deleted successfully');
		       redirect(base_url('admin/Info_detail/view'));
		     }	
	        
	  }  
	  
	  
	     // ------------------------------- Bulk Action activate, deactivate and delete  ------------------------------		  
	     // ------------------------------- Bulk Action activate, deactivate and delete  ------------------------------		  
	  	  // ------------------------------- Bulk Action activate, deactivate and delete  ------------------------------		  
       public function bulk_action()
	     {
		     
		       // ------------------------------- Bulk Action  delete  ------------------------------		  	 
				if($this->input->post('Delete')=='Delete')
				    {
					   //----------------------------------------------   
					     $delete_id=$this->input->post('bb');
						 if(count($delete_id)>0)
						  {
						        $id_str=implode(",",$delete_id);
								$this->load->model('admin/Info_detailmanager_Page');
								$delete_sussess=$this->Info_detailmanager_Page->admin_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('infodetails', 'Records deleted successfully');
									   redirect(base_url('admin/Info_detail/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('infodetails', 'Nothing to delete');
									   redirect(base_url('admin/Info_detail/view'));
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
								$this->load->model('admin/Info_detailmanager_Page');
								$data['Status']='N';
								$delete_sussess=$this->Info_detailmanager_Page->admin_deactivate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('infodetails', 'Records deactivate successfully');
									   redirect(base_url('admin/Info_detail/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('infodetails', 'Nothing to activate');
									   redirect(base_url('admin/Info_detail/view'));
						   }			 
					}
			  // ------------------------------- Bulk Action activate  ------------------------------			
				if($this->input->post('Activate')=='Activate')
				    {
					   //-------------------------------------------------------------------------------
					     $id=$this->input->post('bb');
						 if(count($id)>0)
						  {
						        $id_str=implode(",",$id);
								$this->load->model('admin/Info_detailmanager_Page');
								$data['Status']='Y';
								$delete_sussess=$this->Info_detailmanager_Page->admin_activate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('infodetails', 'Records activated successfully');
									   redirect(base_url('admin/Info_detail/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('infodetails', 'Nothing to activate');
									   redirect(base_url('admin/Info_detail/view'));
						   }			 
					}
				
			
		 }


	  
	
 }

?>
