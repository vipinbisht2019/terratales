<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About_us extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load about model --------------------		
		      $this->load->model('About_page') ;
			  $data['about']=$this->About_page->about_data();
			  $this->load->view('about',$data);
	  }
	  
	 public function company_profile(){

	 	  		 $data=$this->comman_data();
	     		
		     	 $this->load->model('About_page') ;
			  	 $data['company_profile']=$this->About_page->company_profile();
			  	  $data['svg']=$this->About_page->svg();
	 
			  	 $this->load->view('company_profile',$data);			  
			  
	 }
	 	 
	  public function why_travel_with_us(){

	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page') ;
			  	$data['company_profile']=$this->About_page->why_travel_with_us();
	 
			  	$this->load->view('why_us',$data);
			  
			  
	 }
	 
	 
	  public function our_trips(){

	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page') ;
			  	$data['company_profile']=$this->About_page->company_profile();
	 
			  	$this->load->view('why_us',$data);
			  
			  
	 }
	 
	 
	  public function guest_review(){

	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page') ;
			  	$data['company_profile']=$this->About_page->company_profile();
	 
			  	$this->load->view('why_us',$data);
			  
			  
	 }
	 public function term_condition(){

	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page') ;
			  	$data['term_condition']=$this->About_page->term_condition();
	 
			  	$this->load->view('terms_conditions',$data);
			  
			  
	 }
	 
	  public function privacy_policy(){

	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['privacy_policy']=$this->About_page->privacy_policy();
			  	$this->load->view('privacy_policy',$data);
			  
			  
	 }
	 public function review(){


	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['review']=$this->About_page->review();
	 
			  	$this->load->view('review',$data);
			  
			  
	 }
	  public function travel_with_confidence(){


	 	  		$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['travel']=$this->About_page->travel_with_confidence();
	 
			  	$this->load->view('travel_with_confidence',$data);
			  
			  
	 }
	 public function blog()
	 {
	 			$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['blog']=$this->About_page->blog();
			  	$data['blo']=$this->About_page->blo();
	 
			  	$this->load->view('blog',$data);

	 }
	 public function blog_detail()
	 {
	 			$data=$this->comman_data();
	     		$detailid = $this->uri->segment(3);
		      	$this->load->model('About_page');
			  	
			  	$data['blog_detail']=$this->About_page->blog_detail($detailid);
	 
			  	$this->load->view('blog_detail',$data);

	 }
	  public function video_app()
	 {
	 		 	$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['video_app']=$this->About_page->video_app();
	 
			  	$this->load->view('video_appointment',$data);

	 	
	 }
	  public function our_team()
	 {
	 		 	$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['our_team']=$this->About_page->our_team();
			  	$data['team_member']=$this->About_page->team_member();
			  	
	 
			  	$this->load->view('our_team',$data);

	 	
	 }
	 public function team_detail()
	 {
	 			$data=$this->comman_data();
	     		$teamid=$this->uri->segment(3);
		     	$this->load->model('About_page');
			  	$data['team_detail']=$this->About_page->team_detail($teamid);
			  	
			  	$this->load->view('team_detail',$data);

	 }
	  public function res_tourism()
	 {
	 		 	$data=$this->comman_data();
	     		
		      	$this->load->model('About_page');
			  	$data['res_tourism']=$this->About_page->res_tourism();
	 
			  	$this->load->view('responsible_tourism',$data);

	 	
	 }
	  
 
}

?>
