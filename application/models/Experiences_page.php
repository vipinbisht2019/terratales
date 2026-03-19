<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
  
class Experiences_page extends MY_model
  {
		
		public function experiences_data($exp_urlNew)
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_experiences');
				$this->db->where('url',$exp_urlNew);
				$this->db->where('Status', 'Y');
				$this->db->order_by('SortOrder', 'asc');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 
				
			}						
			
		public function experiences_gallery($exp_urlNew)
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_experiences');
			//	$this->db->where('url',$exp_urlNew);
				$this->db->where('Status', 'Y');
				$this->db->order_by('SortOrder', 'asc');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 				
			}
						
			
}

?>