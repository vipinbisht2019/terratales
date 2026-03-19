<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Book_appointment extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load about model --------------------		
		      $this->load->model('Book_appointment_page') ;
			  $data['destination_list']=$this->Book_appointment_page->destination_list();
			  $this->load->view('book_appointment',$data);
	  }

	  public function test(){
	  	  $this->load->view('test');
	  }
 
 	public function book(){
	
		// $this->load->library('form_validation');
		// $this->form_validation->set_rules('title', 'Name', 'required');
		// $this->form_validation->set_rules('first_name', 'Name', 'required');
		// $this->form_validation->set_rules('last_name', 'Phone', 'required');
		// $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email');
		// $this->form_validation->set_rules('phone', 'Comments', 'required');
		
		if($this->form_validation->run() == true) 
		{
		
			$data=$this->comman_data();
			$data= array();
			
			$video ='';
			if($_POST['VideoCall'] == 'true'){
				
				$video  = 'yes';
				
			}else{
			
				$video  = 'no';
			}
			
			$data['title'] = $_POST['title'];
			$data['first_name'] = $_POST['first_name'];
			$data['last_name'] = $_POST['last_name'];
			$data['email'] = $_POST['email'];
			$data['phone'] = $_POST['phone'];
			$data['destination'] = $_POST['destination'];
			$data['travel_plans'] = $_POST['tavel_plans'];
			$data['video_call'] = $video;
			$data['status'] = 'Inactive'; 
			
			$this->load->model('Book_appointment_page') ;
			$id=$this->Book_appointment_page->book($data);
			if($id == 1){
			
				$message = '<p>Dear ';
				$message .= ''.$_POST['first_name'].'';
				$message .= '<p>Thank you for writing to MTA Destinations.</p>';
				$message .= '<p>This is an automated response to acknowledge the receipt of your e-mail. We assure you of a response through one of our executives within 1 working day from the date of receipt of your e-mail (Please note: We are closed on Sundays).</p>';
				$message .= '<p>To help us service your requirements and respond to your queries faster, it is important that you fill  your accurate contact details ('; 
				$message .= ''.$_POST['phone'].'';
				$message .= ''.$_POST['email'].'';
				$message .= 'are registered with us. This helps us verify the authenticity of communication received and enhance security. In case you have not updated your information with us, please do so now by contacting our Customer Engagement Team.</p>';
				$message .='<p>We value your relationship with us and look forward to a long and happy association with you.</p>';
	
	
				$to = $_POST['email'];
				$subject = "Automated Response from MTA Destinatons";
				
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: My Tour Advisor <info@mytouradvisor.com>' . "\r\n";  
			
			mail($to, $subject, $message, $headers);
				
			
			}
			
			$this->session->set_flashdata('book', 'Thank You for booking the video appointment with us, We will revert as soon as possible!');
				
		
			redirect(base_url('book_appointment'));
		}else{
		       $this->session->set_flashdata('book', 'Thank You for booking the video appointment with us, We will revert as soon as possible!');
			redirect(base_url('book_appointment'));
		}
		
	}
}

?>
