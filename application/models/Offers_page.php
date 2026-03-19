<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Offers_page extends MY_model
  {

		
		public function offers()
		    {
			    
				$this->db->where('page_id', '33');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function offers_list(){
			
			
				$this->db->select('thi.*,ul.locationsId,locationsName');
				$this->db->from('usc_tourgeneralinfo as thi');
				$this->db->join('usc_tour_location as utl','thi.TourId = utl.TourId','left');
				$this->db->join('usc_locations as ul','ul.locationsId = utl.locationsId','left');
				$this->db->where('thi.IsOffers', 'Y');
				$this->db->where('thi.Status', 'Y');
				//$this->db->limit('3','0');
				$query = $this->db->get()->result_array();
				
				 foreach($query as $key => $departValue){

	   		    	$this->db->select('*');
	   		    	$this->db->from('usc_tourgeneral_depatureinfo');
	   		    	$this->db->where('tour_id',$departValue['TourId']);
	   		    	$query[$key]['tourDepartList'] = $this->db->get()->result_array();


	   		    } 
				return $query;
			
				/*$this->db->where('IsOffers', 'Y');
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_tourgeneralinfo'); 
				return $query->result_array();
				$this->db->close();*/
			
		}
		
			public function destination_list(){
			
			
				//$this->db->where('SortOrder', 'DESC');
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_locations'); 
				
				//echo $this->db->last_query(); die;
				return $query->result_array();
				$this->db->close();
			
		}
		
			public function theme_list(){
			
			
				//$this->db->where('SortOrder', 'DESC');
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_theams'); 
				return $query->result_array();
				$this->db->close();
			
		}
}
   


?>