<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
  
class Glimpsesofindia_page extends MY_model
  {
		
		public function glimpsesofindia_data($urlNew)
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_glimpses_of_india');
				$this->db->where('url',$urlNew);
				$this->db->where('Status', 'Y');
				$this->db->order_by('SortOrder', 'asc');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 
				
			}						
			
		public function glimpsesofindia_gallery($urlNew)
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_glimpses_of_india');
			//	$this->db->where('url',$exp_urlNew);
				$this->db->where('Status', 'Y');
				$this->db->order_by('SortOrder', 'asc');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 				
			}
						
			
}

?>