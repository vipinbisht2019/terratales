<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Contactus_page extends MY_model
  {

		
		public function contactus_data()
		    {
			    
				$this->db->where('page_id', '15');
	   		    $query = $this->db->get('usc_static_pages');
				
				return $query->result_array();
				$this->db->close();  
			}
			
			public function contactAdd($data){
		
		   if($this->db->insert('usc_contact',$data)){
		   	
				return 1;
		   }else{
		   
		   		return 0;
		   }

		
	}
			
			
}
   


?>