<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Book_appointment_page extends MY_model
  {

		
		public function destination_list()
		    {
			    $this->db->where('Status', 'Y');
				$this->db->where('ParentID', '0');
	   		    $query = $this->db->get('usc_locations');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function book($data){
		
			
			if($this->db->insert('usc_bookappointment',$data)){
			 
				return 1;
			
			}else{
			
				return 0;
			}
		
		}
	 
    
}
   


?>