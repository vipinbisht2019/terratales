<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
  
class Termsconditions_page extends MY_model
  {
		
		public function termsconditions_data()
		    {
			    
				$this->db->where('page_id', '9');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
}

?>