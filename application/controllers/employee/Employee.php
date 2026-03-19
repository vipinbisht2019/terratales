<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class  Employee extends MY_controller {

   function __construct()
   { 
	   parent::__construct(); 
	   $this->valid_user(); 
   } 
	public function emp_details()
	{
		$this->load->model('employee/Employeemanage');
	 
	   	if($this->input->post('flag')=='yes') 
		{
			$this->load->library('form_validation');
			$this->form_validation->set_rules('FirstName', 'first name', 'required');
			$this->form_validation->set_rules('LastName', 'last name', 'required');
			$this->form_validation->set_rules('EmailID', 'email', 'required|valid_email');
			$this->form_validation->set_rules('PhoneNO', 'phone no.', 'required');
			$this->form_validation->set_rules('UserName', 'user name', 'required');
			$this->form_validation->set_rules('Password', 'password', 'required');
			$id=$this->input->post('id');
					
			$UserName=$this->input->post('UserName');
			$is_duplicate=$this->Employeemanage->check_duplicate_edit('UserName', $UserName,$id);
			$EmailID=$this->input->post('EmailID');
			$is_duplicate_eamil=$this->Employeemanage->check_duplicate_edit('EmailID', $EmailID,$id);
					
						
			if($this->form_validation->run() == true && $is_duplicate==1 && $is_duplicate_eamil==1) 
			{
			  
				$data=$_POST;
						
				for($i = 0; $i <  count($_FILES['SmallImage']['name']); $i++) 
				{
					if($_FILES['SmallImage']['name'][$i]!= '')
					{											
						$config['upload_path'] = './uploads/employee/';
						$config['allowed_types'] = 'gif|jpg|png|jpeg';
						$this->load->library('upload', $config);
						
						$_FILES['userfile']['name']     = $_FILES['SmallImage']['name'][$i];
						$_FILES['userfile']['type']     = $_FILES['SmallImage']['type'][$i];
						$_FILES['userfile']['tmp_name'] = $_FILES['SmallImage']['tmp_name'][$i];
						$_FILES['userfile']['error']    = $_FILES['SmallImage']['error'][$i];
						$_FILES['userfile']['size']     = $_FILES['SmallImage']['size'][$i];
											
											
						$field_name = "userfile";
						if($this->upload->do_upload($field_name))
						 {
							  $uploaddata = array('upload_data' => $this->upload->data());
							  $uploadfile1=$uploaddata['upload_data']['file_name'];
							  if($i==0)
								{
								  @array_push($data['Photo']=$uploadfile1,$uploadfile1);
								}
							   
						   } 
					   }
				}	
					
						
				$id=$data['id'];
							
				unset($data['flag']);
				unset($data['smt_enter']);
				unset($data['id']);
							  
							
				$HotelEdit=$this->Employeemanage->employee_edit_data($data,$id);
				  
				 $this->session->set_flashdata('employee', 'Records updated successfully');
				 redirect(base_url('employee/employee/emp_details'));
			}
			 else
			  {
					 if($is_duplicate==0)
					  {
						 $this->session->set_flashdata('employee', 'Login-Id is already exist. Please enter other login-id ');
					  }
					   if($is_duplicate_eamil==0)
					  {
						 $this->session->set_flashdata('employee', 'Email is already exist. Please enter other email');
					  }
					$data['employee_details']=$this->Employeemanage->employee_details();
					$data['employee']=$this->Employeemanage->employee_dropdown(); 
					$this->load->view('employee/employee_modify',$data);
			  } 	  
					  
		}
	   else
		 {
			   $id=$this->input->get('id');
				$data['employee_details']=$this->Employeemanage->employee_details();
				$data['employee']=$this->Employeemanage->employee_dropdown(); 
			   $this->load->view('employee/employee_modify',$data);
		 }					
	  }	
}

?>
