<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Hotel extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load about model --------------------		
		      //$this->load->model('Hotel_page') ;
			  
			
			$this->load->model('Hotel_page');
			
			$data['resorts_lodges'] = $this->Hotel_page->resorts_lodges();
			$data['luxury_home_stays'] = $this->Hotel_page->luxury_home_stays();
			
			$data['slider_hotel'] = $this->Hotel_page->slider_data();
			
			 
			$this->load->view('hotel/index',$data);
	  }
	  
	public function hoteldetail(){

		$data=$this->comman_data();

		$this->load->model('Hotel_page');

		$hotelName = $this->uri->segment(3);

		$hotelId = $this->Hotel_page->getHotelId($hotelName);
		//echo $hotelId; die;

		$data['hotelDetail'] = $this->Hotel_page->detail($hotelId);

		$this->load->view('hotel/hotel_detail',$data);

	}

	public function about_us()
		{
		//	echo "hotel about done"; 
		//	die;
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['about_hotel']=$this->Hotel_page->about_data();
			$this->load->view('hotel/about_view',$data);
		   
		}
		
		// services static
	public function services()
		{
		
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['services_hotel']=$this->Hotel_page->services_data();
			$this->load->view('hotel/services_view',$data);
		   
		}
		
	public function ourteam()
		{
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['ourteam_hotel']=$this->Hotel_page->ourteam_data();
			$this->load->view('hotel/ourteam_view',$data);
		   
		}
		
		// media static
		
		public function media()
		{
		
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['media_hotel']=$this->Hotel_page->media_data();
			$this->load->view('hotel/media_view',$data);
		   
		}
		
		// blog listing static
		public function blog_list()
		{
		
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['blog_hotel_list']=$this->Hotel_page->blog_list_data();
			$this->load->view('hotel/blog_listing',$data);
		   
		}

		// blog detail static
		public function blog()
		{
		
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['blog_hotel']=$this->Hotel_page->blog_data();
			$this->load->view('hotel/blog_view',$data);
		   
		}
		
		// contactus static
		public function contactus()
		{
		
			$data=$this->comman_data();
			$this->load->model('Hotel_page');	   
		   
			$data['contactus_hotel']=$this->Hotel_page->contactus_data();
			$this->load->view('hotel/contactus_view',$data);
		   
		}
	
}

?>
