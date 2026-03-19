<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load about model --------------------		
		      $this->load->model('Contactus_page') ;
			  
			  $data['contact_us']=$this->Contactus_page->contactus_data();
			  // echo "<pre>";  print_r($data);  die;
			  $this->load->view('contact_us',$data);
	  }
	  
	    public function contactAdd(){
	  		
			//echo '<pre>'; print_r($_POST); die;
			$data=$this->comman_data();
			$this->load->model('Contactus_page');
			$data = $_POST;
		//	print_r($data);
		//	die();
						
			$conid=$this->Contactus_page->contactAdd($data);
			
		if($conid == 1){
				
				$message = '<p>Dear ';
				$message .= ''.$_POST['first_name'].'';
				$message .= '<p>Thank you for writing to Terratales.</p>';
				$message .= '<p>This is an automated response to acknowledge the receipt of your e-mail. We assure you of a response through one of our executives within 1 working day from the date of receipt of your e-mail (Please note: We are closed on Sundays).</p>';
				$message .= '<p>To help us service your requirements and respond to your queries faster, it is important that you fill  your accurate contact details ( ';
				$message .= ' '.$_POST['mobile_no'].' ' ;
				$message .= ' '.$_POST['email'].' ';
			//	$message .= ' '.$_POST['address'].' ';
				$message .= ' ) are registered with us. This helps us verify the authenticity of communication received and enhance security. In case you have not updated your information with us, please do so now by contacting our Customer Engagement Team.</p>';
				$message .='<p>We value your relationship with us and look forward to a long and happy association with you.</p>';
				
	
				$to = $_POST['email'];
				$subject = "Automated Response from Terratales";
				
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: Terratales <info@terratales.com>' . "\r\n"; 
								
			
			mail($to, $subject, $message, $headers);
				
			}
						
			//die;		
			    $this->session->set_flashdata('contact', 'Thankyou');	
				redirect(base_url('contact'));
							   
		
	  }  
	  
	
}

?>
