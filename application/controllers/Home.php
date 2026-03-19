<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends User_controller 
 {

	/**
	 * Index Page for this controller.
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *                - or -
	 * 		http://example.com/index.php/welcome/index
	 *	              - or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html  navigation  zigore@13579
	 */
			public function index()
			  {
				 // echo "tourlist";
				//  die();
					$data=$this->comman_data();
					$this->load->model('Home_page');	
					
				// $data['sliders']=$this->Home->gaetdata_sliders();				
				
					$data['banner_home']=$this->Home_page->banner_home();
					$data['about_home']=$this->Home_page->about_home();
					$data['experiences_home']=$this->Home_page->experiences_home();				
					$data['popular_itinerary']=$this->Home_page->popular_itinerary();

                //    $options = ($fasthash) ? array('cost' => 4) : array();
					

               /*   $md= md5('Admin@2018$#');
                 
				   $hash='$2y$10$8hbh1awpGexR0lla9g37Tu3h.DN3mOVoYkHwrI31gGYrmoh64xVVa';
				  
						  if (password_verify('guest', $hash)) {
							echo '<br>Password is valid!';
						} else {
							echo '<br>Invalid password.';
						}
*/
				
				//	$this->load->view('index',$data);
					$this->load->view('home',$data);
			  }

 }
 
?>