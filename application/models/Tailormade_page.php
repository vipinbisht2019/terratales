<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Tailormade_page extends MY_model
  {

		
		public function tailormade()
		    {
			    
				$this->db->where('page_id', '24');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function tailormade_list(){
			
				/*
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_tourgeneralinfo');*/
				
				$this->db->select('thi.*,ul.locationsId,locationsName');
				$this->db->from('usc_tourgeneralinfo as thi');
				$this->db->join('usc_tour_location as utl','thi.TourId = utl.TourId','left');
				$this->db->join('usc_locations as ul','ul.locationsId = utl.locationsId','left');
				$this->db->where('thi.IsTailormade', 'Y');
				$this->db->where('thi.Status', 'Y');
				$this->db->limit('3','0');
				$query = $this->db->get()->result_array();
				return $query;
				$this->db->close();  
		
		}

		public function add($title,$firstname,$lastname,$email,$country,$address,$phoneno,$desiredplace,$preferedmonth,$lengthtrip,$adultguest,$childguest,$aboutjourney){
			$data = array(
		        'title' =>$title,
		        'first_name' =>$firstname,
		        'last_name'=>$lastname,
		        'email'=>$email,
		        'country'=>$country,
		        'address'=>$address,
		        'phone'=>$phoneno,
		        'desire_place'=>$desiredplace,
		        'place_to_visit'=>$preferedmonth,
		        'ideal_lenght'=>$lengthtrip,
		        'number_of_adult'=>$adultguest,
		        'number_of_child'=>$childguest,
		        'description'=>$aboutjourney,

       // echo $title.$firstname.$lastname.$email.$country.$address.$phoneno.$desiredplace.$preferedmonth.$lengthtrip.$adultguest.$childguest.$aboutjourney; die;
     );
      
      if($this->db->insert('tailormadejourney',$data)){
      	return 1;
      //  echo 'success';
         //redirect(base_url('tailormade/tailormade_journey'));
          
       }else{
       	return 0;
        //  echo 'failed';

       };
		}
		
		public function getCountry(){
		
			$this->db->where('status','Y');	
			$q = $this->db->get('usc_country')->result_array();
			return $q;
			$this->db->close();
		
		}
		
}
   


?>