<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Fix_departures_page extends MY_model
  {

		
		public function fix_departure()
		    {
			    
				$this->db->where('page_id', '23');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function fix_departure_list(){
			
				
				$this->db->select('thi.*,ul.locationsId,locationsName');
				$this->db->from('usc_tourgeneralinfo as thi');
				$this->db->join('usc_tour_location as utl','thi.TourId = utl.TourId','left');
				$this->db->join('usc_locations as ul','ul.locationsId = utl.locationsId','left');
				$this->db->where('thi.IsFixDepartures', 'Y');
				$this->db->where('thi.Status', 'Y');
				//$this->db->where('thi.TheamsId',$theamesName[0]['TheamsId']);
				
				/*$this->db->where('IsFixDepartures', 'Y');
				$this->db->where('Status', 'Y');*/
	   		    $query = $this->db->get()->result_array(); 
				 foreach($query as $key => $departValue){

	   		    	$this->db->select('*');
	   		    	$this->db->from('usc_tourgeneral_depatureinfo');
	   		    	$this->db->where('tour_id',$departValue['TourId']);
	   		    	$query[$key]['tourDepartList'] = $this->db->get()->result_array();


	   		    } 
				
				return $query;
				$this->db->close();
			
		}
		
			public function destination_list(){
			
			
				
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_locations'); 
				
				//print_r($query->result_array());
				return $query->result_array();
				$this->db->close();
			
		}
		
			public function theme_list(){
			
			
				
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_theams'); 
	   		    // echo "<pre>";
	   		    // print_r($query->result_array());
	   		    // die();
				return $query->result_array();
				$this->db->close();
			
		}
		
		
			public function tour_filter($themeId){
		
				$theme = str_replace('-', ' ', $themeId);
				$themeName = ucwords($theme);
				
				
				$res = array();
				
				$this->db->where('TheamsName', $themeName);
	   		    $query1 = $this->db->get('usc_theams');
				$theamesName = $query1->result_array();
				
				$this->db->where('TheamsId',$theamesName[0]['TheamsId']);
	   		    $query2 = $this->db->get('usc_theams')->result_array();
			
				
				$this->db->where('TheamsId',$theamesName[0]['TheamsId']);
	   		    $query3 = $this->db->get('usc_tourgeneralinfo')->result_array();
				
				
				$res = array('themeList' => $query2,'tourList' => $query3);
				 // echo "<pre>";
	   	// 	    print_r($res);
	   	// 	    die();
			
			return $res;
			$this->db->close();  
		
		}
   
}


?>