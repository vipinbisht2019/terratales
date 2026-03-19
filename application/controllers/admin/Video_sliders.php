<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Video_sliders extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function view()
	  {
		   $this->load->model('admin/Videoslidersmanage');
		   
		   $this->load->library('pagination');
				$config['base_url'] = base_url('admin/sliders/view');
				$config['per_page'] = 50; 
				$config['total_rows'] =$this->Videoslidersmanage->get_tatal();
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
		   
		   
		   $data['sliders']=$this->Videoslidersmanage->sliders_view($config['per_page'] , $offset);
		   $this->load->view('admin/video_sliders_view',$data);
	  }
// ------------------------------- Add funnctin add record  ------------------------------	
public function add()
  {
 
	   if($this->input->post('flag')=='yes') 
		   {
		   
		   			//print_r($_FILES); die;
					$config['upload_path'] = './uploads/slidervideo/';
					$config['allowed_types'] = 'mp4|avi';
					$this->load->library('upload', $config);
					$field_name = "video";
			   	
		   
		       // -------------------------- form vaildation Image ---------------------------------------
		        $this->load->library('form_validation');
				$this->form_validation->set_rules('Heading', 'heading', 'required');
				$this->form_validation->set_rules('SmallDesc', 'small description', 'required');
				if($this->form_validation->run() == true &&  $this->upload->do_upload($field_name)) 
		             {
							$this->load->model('admin/Videoslidersmanage');
							$data=$_POST;
							//----------------------------- upload date------------------------------
							 $uploaddata = array('upload_data' => $this->upload->data());
						     $uploadfile1=$uploaddata['upload_data']['file_name'];
							 	@array_push($data['video']=$uploadfile1,$uploadfile1);
							//----------------------------- upload date------------------------------
							unset($data['flag']);
							unset($data['smt_enter']);
							$insert=$this->Videoslidersmanage->sliders_add($data);
							if($insert==1)
							 {
								$this->session->set_flashdata('Video sliders', 'Records added successfully');
								redirect(base_url('admin/video_sliders/view'));
							 }
						
					   }
					 else
					   {
					      $error = array('error' => $this->upload->display_errors());
					      $this->load->view('admin/video_sliders_add',$error);
					   }  			
				
		     }
		   else
		     {
			         
		                   $this->load->view('admin/video_sliders_add');
						   
		     }	
		 
	}
// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/Videoslidersmanage")  ;
		    
	       if($this->input->post('flag')=='yes') 
		     {
					$id=$this->input->post('id');
				    $this->load->library('form_validation');
					$this->form_validation->set_rules('Heading', 'heading', 'required');
					$this->form_validation->set_rules('SmallDesc', 'small description', 'required');
					
					if($this->form_validation->run() == true) 
					  {
				  
						 $data=$_POST;							 
						
				//------------------------------------ check file select or not and upload ------------
						 if($_FILES['video']['name']!='')
						    {
						    	//echo "hi";
								$config['upload_path'] ='/uploads/slidersvideo/';
								$config['allowed_types'] = 'mp4|avi';
								$this->load->library('upload', $config);
								$field_name ="video";								
						        if($this->upload->do_upload($field_name))
								     {
										 echo "hi";
								     	 // $this->load->model('admin/Videoslidersmanage');
										  $uploaddata = array('upload_data' => $this->upload->data());
										  $uploadfile1=$uploaddata['upload_data']['file_name'];
										  @array_push($data['video']=$uploadfile1,$uploadfile1);
						         	 }else{

										$error = array('error' => $this->upload->display_errors());
									  }
						     }
				//------------------------------------ END Upload ---------------------------------------------------
				 	// print_r($data);
				 	// die;
						
						 unset($data['flag']);
						 unset($data['smt_enter']);
						
						 $this->Videoslidersmanage->sliders_edit_data($data,$id);
						 
						 // $this->session->set_flashdata('sliders', 'Records updated successfully');
						 redirect(base_url('admin/video_sliders/view'));
					  }
					 else
					  {
						  $data['edit_sliders']=$this->Videoslidersmanage->sliders_edit($id);
						  $this->load->view('admin/video_sliders_modify',$data);
					  } 	  
					  
		     }
	      else
		    {
		  
		         $id=$this->input->get('id');

			  $data['edit_sliders']=$this->Videoslidersmanage->sliders_edit($id);
			  $this->load->view('admin/video_sliders_modify',$data);
	        
		  }	
   }  
// ------------------------------- Delete  funnctin to Delete record  ------------------------------		 
	public function delete()
	  {
			$this->load->model('admin/Videoslidersmanage');
			 $id=$this->input->get('id');
			$delete_sussess=$this->Videoslidersmanage->sliders_delete($id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('video sliders', 'Records deleted successfully');
		       redirect(base_url('admin/video_sliders/view'));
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
								$this->load->model('admin/Videoslidersmanage');
								$delete_sussess=$this->Videoslidersmanage->admin_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('video sliders', 'Records deleted successfully');
									   redirect(base_url('admin/video_sliders/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('video sliders', 'Nothing to delete');
									   redirect(base_url('admin/video_sliders/view'));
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
								$this->load->model('admin/Videoslidersmanage');
								$data['Status']='N';
								$delete_sussess=$this->Videoslidersmanage->admin_deactivate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('video sliders', 'Records deactivate successfully');
									   redirect(base_url('admin/video_sliders/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('video sliders', 'Nothing to activate');
									   redirect(base_url('admin/video_sliders/view'));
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
								$this->load->model('admin/Videoslidersmanage');
								$data['Status']='Y';
								$delete_sussess=$this->Videoslidersmanage->admin_activate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('video sliders', 'Records activated successfully');
									   redirect(base_url('admin/video_sliders/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('video sliders', 'Nothing to activate');
									   redirect(base_url('admin/video_sliders/view'));
						   }			 
					}
				
			
		 }
 
	  
}

?>
