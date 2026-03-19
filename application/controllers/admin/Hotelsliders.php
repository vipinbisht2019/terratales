<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hotelsliders extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function view()
	  {
		   $this->load->model('admin/hotelslidersmanage');
		   
		   $this->load->library('pagination');
				$config['base_url'] = base_url('admin/hotelsliders/view');
				$config['per_page'] = 50; 
				$config['total_rows'] =$this->hotelslidersmanage->get_tatal();
			//---------------------------- optional parameters of paging  ---------------------------------------------------	
				$config['full_tag_open'] = '<ul class="pagination pull-right">';
				$config['full_tag_close'] = '</ul>';
				$config['first_link'] = 'First';
                $config['first_tag_open'] = '<li>';
                $config['first_tag_close'] = '</li>';
				$config['last_link'] = 'Last';
                $config['last_tag_open'] = '<li>';
                $config['last_tag_close'] = '</li>';
				$config['num_tag_open'] = '<li>';
                $config['num_tag_close'] = '</li>';
				$config['next_link'] = 'Next &gt;';
				$config['next_tag_open'] = '<li>';
				$config['next_tag_close'] = '</li>';
				$config['prev_link'] = '&lt; Prev';
				$config['prev_tag_open'] = '<li>';
				$config['prev_tag_close'] = '</li>';
				$config['cur_tag_open'] = '<li class="active"><a href="#">';
                $config['cur_tag_close'] = '</a></li>';
				$this->pagination->initialize($config); 
	            $offset=$this->uri->segment(4);
		   
		   
		   $data['sliders']=$this->hotelslidersmanage->sliders_view($config['per_page'] , $offset);
		   $this->load->view('admin/hotelsliders_view',$data);
	  }
// ------------------------------- Add funnctin add record  ------------------------------	
public function add()
  {

 	   if($this->input->post('flag')=='yes') 
		   {
			
	   
		       // -------------------------- form vaildation Image ---------------------------------------
		        $this->load->library('form_validation');
			//	$this->form_validation->set_rules('Image', 'Image', 'required');
				
			
				
			//	if($this->form_validation->run() == true )
			//	{
						 
							$this->load->model('admin/hotelslidersmanage');
							$data=$_POST;
							
						//	  echo "<pre>"; print_r($data); die;
						
						
							//----------------------------- upload date------------------------------
							
						if($_FILES['Images']['name'] != '')
							{
							
							$config['upload_path'] = './uploads/sliders/';
							$config['allowed_types'] = 'gif|jpg|png|jpeg';
							$config['size']	= '221188';				
							$config['max_width'] = '2000';
							$config['max_height'] = '900';
							$this->load->library('upload', $config);
							$field_name = "Images";
							if($this->upload->do_upload($field_name))
									{
										
										$uploaddata = array('upload_data' => $this->upload->data());
										$uploadfile1=$uploaddata['upload_data']['file_name'];
										@array_push($data['Images']=$uploadfile1,$uploadfile1);
									} 
							} 						 
														
							
							unset($data['flag']);
							unset($data['smt_enter']);
							
							//  echo "<pre>"; print_r($data); die;
							$insert=$this->hotelslidersmanage->sliders_add($data);
							if($insert==1)
							 {
								$this->session->set_flashdata('sliders', 'slider added successfully');
								redirect(base_url('admin/hotelsliders/view'));
							 }
						
					//   }
					// else
					//   {
						   
					   //   $error = array('error' => $this->upload->display_errors());
					  //    $this->load->view('admin/hotelsliders_add',$error);
						  
						  
					//	   $this->load->view('admin/hotelsliders_add');
				//	   }  			
				
		     }
		   else
		     {
			         
		                   $this->load->view('admin/hotelsliders_add');
						   
		     }	
		 
	}
// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/hotelslidersmanage")  ;
		    
	       if($this->input->post('flag')=='yes') 
		     {
				//    $this->load->library('form_validation');
					
				//	$this->form_validation->set_rules('Heading', 'heading', 'required');
				//	$this->form_validation->set_rules('SmallDesc', 'small description', 'required');
				
					 $id=$this->input->post('id');
					 
				//	if($this->form_validation->run() == true) 
					//  {
				  
						 $data=$_POST;
							 //print_r($_FILES);


						if($_FILES['Images']['name'] != '')
							{
							
						$config['upload_path'] = './uploads/sliders/';
						$config['allowed_types'] = 'gif|jpg|png|jpeg';
						$config['size']	= '221188';				
						$config['max_width'] = '2000';
						$config['max_height'] = '900';
						$this->load->library('upload', $config);
						$field_name = "Images";
						if($this->upload->do_upload($field_name))
								{
									
									$uploaddata = array('upload_data' => $this->upload->data());
									$uploadfile1=$uploaddata['upload_data']['file_name'];
									@array_push($data['Images']=$uploadfile1,$uploadfile1);
								} 
							} 
							 
				//------------------------------------ END Upload ---------------------------------------------------
				 
						 
						 unset($data['flag']);
						 unset($data['smt_enter']);
						 unset($data['id']);
						 $this->hotelslidersmanage->sliders_edit_data($data,$id);
						 
						 $this->session->set_flashdata('sliders', 'slider updated successfully');
						 redirect(base_url('admin/hotelsliders/view'));
					//  }
					// else
					 // {
					//	  $data['edit_sliders']=$this->hotelslidersmanage->sliders_edit($id);
					//	  $this->load->view('admin/hotelsliders_modify',$data);
					//  } 	  
					  
		     }
	      else
		    {
		  
		         $id=$this->input->get('id');
			  $data['edit_sliders']=$this->hotelslidersmanage->sliders_edit($id);
			  $this->load->view('admin/hotelsliders_modify',$data);
	        
		  }	
   }  
// ------------------------------- Delete  funnctin to Delete record  ------------------------------		 
	public function delete()
	  {
			$this->load->model('admin/hotelslidersmanage');
			 $id=$this->input->get('id');
			$delete_sussess=$this->hotelslidersmanage->sliders_delete($id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('sliders', 'slider deleted successfully');
		       redirect(base_url('admin/hotelsliders/view'));
		     }	
	        
	  }  
	  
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
								$this->load->model('admin/hotelslidersmanage');
								$delete_sussess=$this->hotelslidersmanage->admin_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('sliders', 'slider deleted successfully');
									   redirect(base_url('admin/hotelsliders/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('sliders', 'Nothing to delete');
									   redirect(base_url('admin/hotelsliders/view'));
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
								$this->load->model('admin/hotelslidersmanage');
								$data['Status']='N';
								$delete_sussess=$this->hotelslidersmanage->admin_deactivate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('sliders', 'slider deactivate successfully');
									   redirect(base_url('admin/hotelsliders/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('sliders', 'Nothing to activate');
									   redirect(base_url('admin/hotelsliders/view'));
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
								$this->load->model('admin/hotelslidersmanage');
								$data['Status']='Y';
								$delete_sussess=$this->hotelslidersmanage->admin_activate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('sliders', 'slider activated successfully');
									   redirect(base_url('admin/hotelsliders/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('sliders', 'Nothing to activate');
									   redirect(base_url('admin/hotelsliders/view'));
						   }			 
					}
				
			
		 }
 
	  
}

?>
