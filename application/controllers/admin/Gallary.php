<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Gallary extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
	public function view()
	  {
		   $this->load->model('admin/Gallarymanager');
		   
		        $this->load->library('pagination');
				$config['base_url'] = base_url('admin/gallary/view');
				$config['per_page'] = 50; 
				$config['total_rows'] =$this->Gallarymanager->get_tatal();
//---------------------------- optional parameters of paging  -------------------------------------------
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
			$id=$this->input->get('id');
//-------------------------------------------------------------------------------------------------------	 
//-------------------------------------------------------------------------------------------------------	
			$data['id'] = $id;
		    $data['gallary']=$this->Gallarymanager->gallary_view($config['per_page'],$offset,$id);
		 
		
		
		    $this->load->view('admin/gallary_view',$data);
	  }
//------------------------------- Add funnctin add record  ----------------------------------------------	
public function add()
  {
	    //echo"------------".$this->input->post('flag');
		// die();
		 
	if($this->input->post('flag')=='yes') 
		   {
			// echo "<pre>"; print_r($_POST);
			// echo "<pre>"; print_r($_FILES); die;
		 		   
				$config['upload_path'] = './uploads/gallary/';
				$config['allowed_types'] = 'gif|jpg|png|jpeg';
				$this->load->library('upload', $config);
				$field_name = "photo";
				
		  // -------------------------- form vaildation ---------------------------------------	   
						$this->load->library('form_validation');
						$this->form_validation->set_rules('ptitle', 'gallary title', 'required');
						//$this->form_validation->set_rules('HotelId', 'hotel', 'required');
				
				if($this->upload->do_upload($field_name)) 
		             {
						// echo "heloe";
						// die();
					       $uploaddata = array('upload_data' => $this->upload->data());
						   $uploadfile1=$uploaddata['upload_data']['file_name'];
						  $id=$_POST['id'];
						 // die();
						   
						    $this->load->model('admin/Gallarymanager');
							$data=$_POST;
						//	print_r($data);
						//	die();
							@array_push($data['photo']=$uploadfile1,$uploadfile1);
							unset($data['flag']);
							unset($data['smt_enter']);
							unset($data['id']);
							$insert=$this->Gallarymanager->gallary_add($data);
							if($insert==1)
							 {
								$this->session->set_flashdata('gallary', 'Records added successfully');
							//	redirect(base_url('admin/gallary/view'));
							//	redirect(base_url('admin/gallary_images/view?id='.$id));
								redirect(base_url('admin/gallary/add?id='.$id));
							 }
						
					   }
					 else
					   {
						    
						   $id=$this->input->get('id');
							$error = array('error' => $this->upload->display_errors());
							$this->load->model('admin/Gallarymanager'); 
							$data['gallary_hotel']=$this->Gallarymanager->gallary_hotel(); 
							$data['id'] = $id;							
						//	$this->load->view('admin/gallary_add',$data);
							$this->load->view('admin/gallary/add?id='.$id,$data);
						//	$this->load->view('admin/gallary_add?id='.$id,$data);
					   }  			
				
		     }
		   else
		     {
						$id=$this->input->get('id');
					   $this->load->model('admin/Gallarymanager');
					   $data['gallary_hotel']=$this->Gallarymanager->gallary_hotel();
					   $data['id'] = $id;
					   $this->load->view('admin/gallary_add',$data);

					   
			 }	
		 
	}
// ------------------------------- Edit  funnctin edit record  ------------------------------		  
public function edit()
   {
	       $this->load->model("admin/Gallarymanager")  ;
		    
			
			 $ids = $this->input->get('id');
		$tour_IDs = $this->input->get('hotelid');
		
	       if($this->input->post('flag')=='yes') 
		     {
				 
				   $ids11 = $this->input->post('photo_id');
				$tour_IDs11 = $this->input->post('gallery_id');
				
			      $uploadcheck='';
			 		$this->load->library('form_validation');
				    $this->form_validation->set_rules('ptitle', 'gallary title', 'required');
					//$this->form_validation->set_rules('HotelId', 'hotel', 'required');
					 $id=$this->input->post('id');
					if($this->form_validation->run() == true) 
					  {
				  		 $data=$_POST;
						 
						 
						    //------------------------------------ check file select or not and upload ------------
						 if($_FILES['photo']['name'] != '')
						   {
								$config['upload_path'] = './uploads/gallary/';
								$config['allowed_types'] = 'gif|jpg|png|jpeg';
								$this->load->library('upload', $config);
								$field_name = "photo";
						        
								  if($this->upload->do_upload($field_name))
								     {
									      $uploaddata = array('upload_data' => $this->upload->data());
						                  $uploadfile1=$uploaddata['upload_data']['file_name'];
									      @array_push($data['photo']=$uploadfile1,$uploadfile1);
						         	 } 
						     }
						 
			      //------------------------------------ END Upload ---------------------------------------------------
						 
						 
						 unset($data['flag']);
						 unset($data['smt_enter']);
						 unset($data['id']);
						  unset($data['gallery_id']);
							 unset($data['photo_id']);
						 
						 $insert = $this->Gallarymanager->gallary_edit_data($data,$id,$ids11,$tour_IDs11);
						 
						 
						 if($insert > 0)
							 {
								   $tourIdNew =str_replace("%20","",$insert);
								// die();
								$this->session->set_flashdata('gallary_image', 'Records added successfully');
							//	echo "hello";
							//	die();
								redirect(base_url('admin/gallary/view?id='.$tourIdNew));
							 }
						 
						 
						 
						// $this->session->set_flashdata('gallary', 'Records updated successfully');
						// redirect(base_url('admin/gallary/view'));
					  }
					 else
					  {  
					       //$error = array('error' => $this->upload->display_errors());
						   $data['edit_gallary']=$this->Gallarymanager->gallary_edit($id);
						   $data['gallary_hotel']=$this->Gallarymanager->gallary_hotel();  
						   $this->load->view('admin/gallary_modify',$data);
					  } 	  
					  
		     }
	      else
		    {
		  
		          $id=$this->input->get('id');
			     $data['edit_gallary']=$this->Gallarymanager->gallary_edit($id);
				 $data['gallary_hotel']=$this->Gallarymanager->gallary_hotel();

				  $data['photoIDS'] = $id;				 
				  $data['tourIDS'] = $tour_IDs;
			     $this->load->view('admin/gallary_modify',$data);
	        
		  }	
   }  
// ------------------------------- Delete  funnctin to Delete record  ------------------------------		 
	public function delete()
	  {
			$this->load->model('admin/Gallarymanager');
			 $id=$this->input->get('id');
			  $hotel_ID=$this->input->get('hotelid');
			$delete_sussess=$this->Gallarymanager->gallary_delete($id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('gallary', 'Records deleted successfully');
			   redirect(base_url('admin/gallary/view?id='.$hotel_ID));
		     //  redirect(base_url('admin/gallary/view'));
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
								$this->load->model('admin/Gallarymanager');
								$delete_sussess=$this->Gallarymanager->admin_delete_bulk($id_str);
								if($delete_sussess==1)	
									 {			
									   $this->session->set_flashdata('gallary', 'Records deleted successfully');
									   redirect(base_url('admin/gallary/view'));
									 }	
							}
						  else
						   {
						               $this->session->set_flashdata('gallary', 'Nothing to delete');
									   redirect(base_url('admin/gallary/view'));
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
								$this->load->model('admin/Gallarymanager');
								$data['Status']='N';
								$delete_sussess=$this->Gallarymanager->admin_deactivate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('gallary', 'Records deactivate successfully');
									   redirect(base_url('admin/gallary/view'));
									
							}
						  else
						   {
						               $this->session->set_flashdata('gallary', 'Nothing to activate');
									   redirect(base_url('admin/gallary/view'));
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
								$this->load->model('admin/Gallarymanager');
								$data['Status']='Y';
								$delete_sussess=$this->Gallarymanager->admin_activate_bulk($id_str,$data);
											
									   $this->session->set_flashdata('gallary', 'Records activated successfully');
									   redirect(base_url('admin/gallary/view'));
									
									 
							}
						  else
						   {
						               $this->session->set_flashdata('gallary', 'Nothing to activate');
									   redirect(base_url('admin/gallary/view'));
						   }			 
					}
				
			
		 }
	  
}

?>
