<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Locations extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function view()
	  {
		        $this->load->model('admin/Locationsmanage');
		   
		        $this->load->library('pagination');
				$config['base_url'] = base_url('admin/locations/view');
				$config['per_page'] = 50; 
				$config['total_rows'] =$this->Locationsmanage->get_tatal();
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
				
		   $data['locations']=$this->Locationsmanage->locations_view($config['per_page'] , $offset);
		   $this->load->view('admin/locations_view',$data);
		   
		  
	  }
// ------------------------------- Add funnctin add record  ------------------------------	
public function add()
  {
	    //echo"------------".$this->input->post('flag');
		// die();
		 
	if($this->input->post('flag')=='yes') 
		   {
		      
		   
		       // -------------------------- form vaildation ---------------------------------------
		        $this->load->library('form_validation');
				$this->form_validation->set_rules('locationsName', 'locations name', 'required');
				$this->form_validation->set_rules('location_url', 'locations url', 'required');
				if($this->form_validation->run() == true) 
		             {
						   $this->load->model('admin/Locationsmanage');
							$data=$_POST;
							
							
							
								//------------------------------------ check file select or not and upload ------------
										 if($_FILES['Photo']['name'] != '')
											{
												$config['upload_path'] = './uploads/tour/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$config['maintain_ratio'] = TRUE;
												$config['max_width'] = '1902';
												$config['max_height'] = '750';
												$this->load->library('upload', $config);
												$field_name = "Photo";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  @array_push($data['Photo']=$uploadfile1,$uploadfile1);
													 } 
											 }
											 
											if($_FILES['menu_image']['name'] != '')
											{
												$config['upload_path'] = './uploads/menu/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$config['maintain_ratio'] = TRUE;
												$config['max_width'] = '173';
												$config['max_height'] = '246';
												$this->load->library('upload', $config);
												$field_name = "menu_image";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  @array_push($data['menu_image']=$uploadfile1,$uploadfile1);
													 } 
											 }
											 
											 if($_FILES['home_image']['name'] != '')
											{
												$config['upload_path'] = './uploads/locations/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$config['max_width'] = '396';
												$config['max_height'] = '316';
												$this->load->library('upload', $config);
												$field_name = "home_image";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  @array_push($data['home_image']=$uploadfile1,$uploadfile1);
													 } 
											 }
								//------------------------------------ END Upload ---------------------------------------------------
							
							unset($data['flag']);
							unset($data['smt_enter']);
							
							$url_New = strtolower($_POST['location_url']);
							$urls = str_replace(" ","-",$url_New);
							$data['location_url'] = $urls;
							
							
						/*	echo "<pre>";
							print_r($data);
							die;
							*/

							$insert=$this->Locationsmanage->locations_add($data);
							if($insert==1)
							 {
								$this->session->set_flashdata('locations', 'Records added successfully');
								redirect(base_url('admin/locations/view'));
							 }
						
					   }
					 else
					   {
					   		$this->load->model('admin/Locationsmanage');
					   	    $data['parent1']=$this->Locationsmanage->locations_dropdown_data();
					        $this->load->view('admin/locations_add',$data);
					   }  			
				
		     }
		   else
		     {
			         		$this->load->model('admin/Locationsmanage');
					   	    $data['parent1']=$this->Locationsmanage->locations_dropdown_data();
		                   	$this->load->view('admin/locations_add',$data);
						   
		     }	
		 
	}
// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/Locationsmanage")  ;
		    
	       if($this->input->post('flag')=='yes') 
		     {
			 	//print_r($_POST); die;
					$this->load->library('form_validation');
					$this->form_validation->set_rules('locationsName', 'locations name', 'required');
					 $id=$this->input->post('id');
					//$IsView=$this->input->post('IsView');
					
					
					 
					if($this->form_validation->run() == true) 
					  {
				  
						 $data=$_POST;
						 		//------------------------------------ check file select or not and upload ------------
										 if($_FILES['Photo']['name'] != '')
											{
												$config['upload_path'] = './uploads/tour/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$config['maintain_ratio'] = TRUE;
												$config['max_width'] = '1902';
												$config['max_height'] = '750';
												$this->load->library('upload', $config);
												$field_name = "Photo";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  @array_push($data['Photo']=$uploadfile1,$uploadfile1);
													 } 
											 }
											 if($_FILES['menu_image']['name'] != '')
											{
												$config['upload_path'] = './uploads/menu/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';
												$config['maintain_ratio'] = TRUE;
												$config['max_width'] = '173';
												$config['max_height'] = '246';
												$this->load->library('upload', $config);
												$field_name = "menu_image";
												if($this->upload->do_upload($field_name))
													 {
														  $uploaddata = array('upload_data' => $this->upload->data());
														  $uploadfile1=$uploaddata['upload_data']['file_name'];
														  @array_push($data['menu_image']=$uploadfile1,$uploadfile1);
													 } 
											 }
											 //print_r($_FILES); die;
											  if($_FILES['home_image']['name'] != '')
											{
												$config['upload_path'] = './uploads/locations/';
												$config['allowed_types'] = 'gif|jpg|png|jpeg';												
												$config['maintain_ratio'] = TRUE;
												$config['max_width'] = '396';
												$config['max_height'] = '316';
												$this->load->library('upload', $config);
												$field_name = "home_image";
												if($this->upload->do_upload($field_name))
												{
													$uploaddata = array('upload_data' => $this->upload->data());
													$uploadfile1=$uploaddata['upload_data']['file_name'];
													@array_push($data['home_image']=$uploadfile1,$uploadfile1);
												}else{

													$error = array('error' => $this->upload->display_errors());

													//$this->load->view('upload_form', $error);

												} 
											 }
								//------------------------------------ END Upload ---------------------------------------------------
						 
						 unset($data['flag']);
						 unset($data['smt_enter']);
						 unset($data['id']);
						 $this->Locationsmanage->locations_edit_data($data,$id);
						 
						 $this->session->set_flashdata('locations', 'Records updated successfully');
						 redirect(base_url('admin/locations/view'));
					  }
					 else
					  {
					  	  $this->load->model('admin/Locationsmanage');
					   	  $data['parent1']=$this->Locationsmanage->locations_dropdown_data();
						  $data['edit_locations']=$this->Locationsmanage->locations_edit($id);
						  $this->load->view('admin/locations_modify',$data);
					  } 	  
					  
		     }
	      else
		    {
		  
		          $id=$this->input->get('id');
		          $this->load->model('admin/Locationsmanage');
				  $data['parent1']=$this->Locationsmanage->locations_dropdown_data();
			      $data['edit_locations']=$this->Locationsmanage->locations_edit($id);
			     $this->load->view('admin/locations_modify',$data);
	        
		  }	
   }  
// ------------------------------- Delete  funnctin to Delete record  ------------------------------		 
	public function delete()
	  {
			$this->load->model('admin/Locationsmanage');
			 $id=$this->input->get('id');
			$delete_sussess=$this->Locationsmanage->locations_delete($id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('locations', 'Records deleted successfully');
		       redirect(base_url('admin/locations/view'));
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
								$this->load->model('admin/Locationsmanage');
								$delete_sussess=$this->Locationsmanage->admin_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('locations', 'Records deleted successfully');
									   redirect(base_url('admin/locations/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('locations', 'Nothing to delete');
									   redirect(base_url('admin/locations/view'));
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
								$this->load->model('admin/Locationsmanage');
								$data['Status']='N';
								$delete_sussess=$this->Locationsmanage->admin_deactivate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('locations', 'Records deactivate successfully');
									   redirect(base_url('admin/locations/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('locations', 'Nothing to activate');
									   redirect(base_url('admin/locations/view'));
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
								$this->load->model('admin/Locationsmanage');
								$data['Status']='Y';
								$delete_sussess=$this->Locationsmanage->admin_activate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('locations', 'Records activated successfully');
									   redirect(base_url('admin/locations/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('locations', 'Nothing to activate');
									   redirect(base_url('admin/locations/view'));
						   }			 
					}
				
			
		 }
 }

?>
