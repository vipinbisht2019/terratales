<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallary_images extends MY_controller {
// ------------------------------------ check valid users -------------------------------------------------------------------
    function __construct()
	  { 
           parent::__construct(); 
           $this->valid_user(); 
      
      } 
	
// ------------------------------- View funnctin load listing page while clicking on management ------------------------------
public function view()
	  {
	       $id=$this->input->get('id');
		   $this->load->model('admin/Gallary_imagemanager');
		   $data['gallary_image']=$this->Gallary_imagemanager->gallary_image_view($id);
		   $data['gallary_name']=$this->Gallary_imagemanager->get_gallary_name($id);
		    $data['id'] = $id;
		   
	   	   $this->load->view('admin/gallary_images_view',$data);
		   
	  }
// ------------------------------- Add funnctin add record  ------------------------------	
public function add()
  {
		 $ids = $this->input->get('id');
		
	 if($this->input->post('flag')=='yes') 
		   {
		       			      
						$config['upload_path'] = './uploads/gallary/';
						$config['allowed_types'] = 'gif|jpg|png|jpeg';
						$this->load->library('upload', $config);
						$field_name = "pitchure";		
				
				
				if($this->upload->do_upload($field_name)) 
		              {
					        
							
							$uploaddata = array('upload_data' => $this->upload->data());
						    $uploadfile1=$uploaddata['upload_data']['file_name'];
							$id=$_POST['id'];
					  
							
						    $this->load->model('admin/Gallary_imagemanager');
							$data=$_POST;
							@array_push($data['pitchure']=$uploadfile1,$uploadfile1);
							unset($data['flag']);
							unset($data['smt_enter']);
						    unset($data['id']);
							
							
							$insert=$this->Gallary_imagemanager->gallary_image_add($data);
							if($insert==1)
							 {
								$this->session->set_flashdata('gallary_image', 'Records added successfully');
								redirect(base_url('admin/gallary_images/view?id='.$id));
							 }
						
					   }
					 else
					   {
						    $error = array('error' => $this->upload->display_errors());
								$id=$this->input->get('id');
					          $this->load->model('admin/Gallary_imagemanager');
						  	  $data['gallary_name']=$this->Gallary_imagemanager->get_gallary_name($id);
							  $data['id'] = $id;
							  $data['error']=$error;
					          $this->load->view('admin/gallary_images_add?id='.$id,$data);
					   }  			
				
		     }
		   else
		     {
			
			      $id=$this->input->get('id');
			      $this->load->model('admin/Gallary_imagemanager');
				  $data['gallary_name']=$this->Gallary_imagemanager->get_gallary_name($id);
				   $data['id'] = $id;
			 	  $this->load->view('admin/gallary_images_add',$data);
			 }	
		 
	}
	
	
	
// ------------------------------- Add funnctin add record  ------------------------------	
public function edit()
  {
		    $ids = $this->input->get('id');
		$tour_IDs = $this->input->get('tourid');
	//	die();
	 if($this->input->post('flag')=='yes') 
		   {
			    $ids11 = $this->input->post('photo_id');
				$tour_IDs11 = $this->input->post('gallery_id');
				
			    $tour_IDs11;
			    $ids11;
			  // die;
		       		
						$config['upload_path'] = './uploads/gallary/';
						$config['allowed_types'] = 'gif|jpg|png|jpeg';
						$this->load->library('upload', $config);
						$field_name = "pitchure";		
				
				
				if($this->upload->do_upload($field_name)) 
		              {
					        
							
							$uploaddata = array('upload_data' => $this->upload->data());
						    $uploadfile1=$uploaddata['upload_data']['file_name'];
							$id=$_POST['id'];
					  
							
						    $this->load->model('admin/Gallary_imagemanager');
							$data=$_POST;
							@array_push($data['pitchure']=$uploadfile1,$uploadfile1);
							unset($data['flag']);
							unset($data['smt_enter']);
						    unset($data['id']);
							 unset($data['gallery_id']);
							 unset($data['photo_id']);
							
						//	echo $ids;
						
							$insert=$this->Gallary_imagemanager->gallary_image_edit($data,$ids11,$tour_IDs11);
							if($insert > 0)
							 {
								   $tourIdNew =str_replace("%20","",$insert);
								// die();
								$this->session->set_flashdata('gallary_image', 'Records added successfully');
							//	echo "hello";
							//	die();
								redirect(base_url('admin/gallary_images/view?id='.$tourIdNew));
							 }
						
					   }
					 else
					   {
						   
	//	       		echo "bye";	
 // die();					
						    $error = array('error' => $this->upload->display_errors());
								$id=$this->input->get('id');
					          $this->load->model('admin/Gallary_imagemanager');
						  	  $data['gallary_name']=$this->Gallary_imagemanager->get_gallary_name($id);
							  $data['id'] = $id;
							  $data['error']=$error;
					          $this->load->view('admin/gallary_images_add?id='.$tour_IDs11,$data);
					   }  			
				
		     }
		   else
		     {
			
			      $id=$this->input->get('id');
				  $tour_IDs = $this->input->get('tourid');
				  				
			      $this->load->model('admin/Gallary_imagemanager');
				  $data['gallary_name']=$this->Gallary_imagemanager->get_gallary_name_edit($id);
				    $data['gallery_id'] = $id;
				   
				   $data['photoIDS'] = $id;
				   $data['tourIDS'] = $tour_IDs;
				  
			 	  $this->load->view('admin/gallary_images_edit',$data);
			 }	
		 
	}
	
	
	

// ------------------------------- Delete  funnctin to Delete record  ------------------------------		 
	public function delete()
	  {
			 $this->load->model('admin/Gallary_imagemanager');
			 $image_id=$this->input->get('image_id');
			 $id=$this->input->get('id');
			$delete_sussess=$this->Gallary_imagemanager->gallary_image_delete($image_id)  ; 
		
		    if($delete_sussess==1)	
		     {			
			   $this->session->set_flashdata('gallary_image', 'Records deleted successfully');
		       redirect(base_url('admin/gallary_images/view?id='.$id));
		     }	
	        
	  }  
	  
}

?>
