<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends User_controller 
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
					$data=$this->comman_data();
					$this->load->model('Home');	
					$data['sliders']=$this->Home->gaetdata_sliders();
					$data['welcome_text']=$this->Home->home_welcome_text();
					$data['tours_home']=$this->Home->home_tours();
					$data['holidays_home']=$this->Home->home_holidays();
					$data['hotels_home']=$this->Home->home_hotels();
					$data['hotels_home_text']=$this->Home->home_hotel_text();
					$data['vehicle_home_text']=$this->Home->home_vehicle_text();
					$data['home_car_category']=$this->Home->home_carhome_category();
					$data['home_buses_temppo_rental']=$this->Home->home_buses_temppo();
					$data['home_bestprice']=$this->Home->home_bestprice_text();
					$data['routes_city']=$this->Home->buses_routes_city(); // search _box
					$data['tours_city']=$this->Home->tours_city(); // search _box
					$data['tour_travel']=$this->Home->tour_travel();
					$data['about_mta']=$this->Home->about_mta();
					$data['tour_home']=$this->Home->tour_home();
					$data['home_adventure']=$this->Home->home_adventure();
					$data['home_destigallery']=$this->Home->home_destigallery();
					$data['home_destination']=$this->Home->home_destination();
					//$data['home_destination_child']=$this->Home->home_destination_child();
					$data['home_theme']=$this->Home->home_theme();
					$data['video_slider']= $this->Home->video_slider();
					




                    $options = ($fasthash) ? array('cost' => 4) : array();
					

               /*   $md= md5('Admin@2018$#');
                 
				   $hash='$2y$10$8hbh1awpGexR0lla9g37Tu3h.DN3mOVoYkHwrI31gGYrmoh64xVVa';
				  
						  if (password_verify('guest', $hash)) {
							echo '<br>Password is valid!';
						} else {
							echo '<br>Invalid password.';
						}
*/

				
					$this->load->view('index',$data);
			  }

 }
