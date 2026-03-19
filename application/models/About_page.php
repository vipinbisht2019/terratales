<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
        
   
class About_page extends MY_model
  {

		
		public function about_data()
		    {
			    
				$this->db->where('page_id', '16');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function company_profile(){
		
				$this->db->where('page_id', '2');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  	
		
		}
		
		public function svg(){
		
				$this->db->where('page_id', '40');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  	
		
		}
		
		public function why_travel_with_us(){
			
				$this->db->where('page_id', '3');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			
		}
		
		public function term_condition(){
		
				$this->db->where('page_id', '6');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			
		
		
		}
		
		public function privacy_policy(){
		
				$this->db->where('page_id', '7');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			
		
		
		}
		 public function video_app()
	 {
	 		 	$this->db->where('page_id', '39');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
	 	
	 }
	 	public function res_tourism()
	 	{
	 			$this->db->where('page_id', '38');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();

	 	}
	 	 public function our_team()
	 {
	 		 	$this->db->where('page_id', '37');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();

	 	
	 }
	 	public function team_member()
	 {
	 			$this->db->select('*');
	 			$this->db->from('usc_staff');
	 			$query = $this->db->get()->result_array(); 
	 			//print_r($query); die;
	 			return $query;
	 			$this->db->close();
	 }
	 	public function team_detail($teamid)
	 {			
	 			$this->db->select('*');
	 			$this->db->from('usc_staff');
	 			$this->db->where('team_id',$teamid);
	 			$query = $this->db->get()->result_array(); 
	 			//print_r($query); die;
	 			return $query;
	 			$this->db->close();

	 }

	  public function blog()
	 {
	 			$this->db->where('page_id', '36');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();	

	 }
	 public function blo()
	 {
	 			$this->db->where('BlogCatID', '4');
	   		    $query = $this->db->get('usc_blog_postings');
				return $query->result_array();
				$this->db->close();


	 }
	  public function blog_detail($detailid)
	 {
	 			$this->db->where('PostingID', $detailid);
	   		    $query = $this->db->get('usc_blog_postings');
				return $query->result_array();
				$this->db->close();
				

	 }

	 public function travel_with_confidence()
	 {
	 			$this->db->where('page_id', '35');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
	 }
		
	public function review(){
				$this->db->where('page_id', '34');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();	
	}
	 
    
}
   


?>