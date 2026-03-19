<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Tailormade extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load about model --------------------		
		      $this->load->model('Tailormade_page');
		      $data['tailormade_cms']=$this->Tailormade_page->tailormade();
			  $data['tailormade']=$this->Tailormade_page->tailormade();
			  $data['tailormade_list']=$this->Tailormade_page->tailormade_list();
			  $this->load->view('tailormade',$data);
	  }


	
	  public function tailormade_journey(){
  // echo "hello"; die;
   $this->load->model('Tailormade_page');
	  	//print_r($_POST);
	  	 if($this->input->post('submit')){
            $title=     $this->input->post('title');
             
            $firstname= $this->input->post('firstname');
            $lastname=  $this->input->post('lastname');
            $email=     $this->input->post('email');
            $country=   $this->input->post('country');
            $address =   $this->input->post('address');
            $phoneno =   $this->input->post('phoneno');
            $desiredplace= $this->input->post('desiredplace');
            $preferedmonth= $this->input->post('preferedmonth');
            $lengthtrip= $this->input->post('lengthtrip');
            $adultguest= $this->input->post('adultguest');
            $childguest= $this->input->post('childguest');
            $aboutjourney= $this->input->post('aboutjourney');

            // echo $title.$firstname.$lastname.$email.$country.$address.$phoneno.$desiredplace.$preferedmonth.$lengthtrip.$adultguest.$childguest.$aboutjourney;  die;

            $conid = $this->Tailormade_page->add($title,$firstname,$lastname,$email,$country,$address,$phoneno,$desiredplace,$preferedmonth,$lengthtrip,$adultguest,$childguest,$aboutjourney);

            if($conid == 1){
				
				$message = '<p>Dear ';
				$message .= ''.$_POST['firstname'].'';
				$message .= '<p>Thank you for writing to MTA Destinations.</p>';
				$message .= '<p>This is an automated response to acknowledge the receipt of your e-mail. We assure you of a response through one of our executives within 1 working day from the date of receipt of your e-mail (Please note: We are closed on Sundays).</p>';
				$message .= '<p>To help us service your requirements and respond to your queries faster, it is important that you fill  your accurate contact details ( ';
				$message .= ' '.$_POST['phoneno'].' ' ;
				$message .= ' '.$_POST['email'].' ';
				$message .= ' '.$_POST['address'].' ';
				$message .= ' ) are registered with us. This helps us verify the authenticity of communication received and enhance security. In case you have not updated your information with us, please do so now by contacting our Customer Engagement Team.</p>';
				$message .='<p>We value your relationship with us and look forward to a long and happy association with you.</p>';

	
				$to = $_POST['email'];
				$subject = "Automated Response from MTA Destinatons";
				
				$headers  = 'MIME-Version: 1.0' . "\r\n";
				$headers .= 'Content-type: text/html; charset=iso-8859-1' . "\r\n";
				$headers .= 'From: My Tour Advisor <info@mytouradvisor.com>' . "\r\n";  
			
			mail($to, $subject, $message, $headers);
				
			}
           			
            	$this->session->set_flashdata('tailormade_journey', 'Thank You for contact with us, We will revert as soon as possible!');
            	  redirect(base_url('tailormade/tailormade_journey'));
            	// $this->load->view('tailormade_journey');
           
        }else{

	  	
	   		$data=$this->comman_data();
		     $this->load->model('Tailormade_page') ;
			 $data['countryList']=$this->Tailormade_page->getCountry();
			 $data['tailormade']=$this->Tailormade_page->tailormade();
	    	$this->load->view('tailormade_journey',$data);


	  }
	}
	  
	  public function request(){
	  	
		///print_r($_POST);
	  
	  }
		
}

?>
