<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
  
class Useragreement_page extends MY_model
  {
		
		public function useragreement_data()
		    {
			    
				$this->db->where('page_id', '8');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
}

?>