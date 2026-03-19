<?php 
   /**
  
  
   */
   class Desktop_page extends CI_Model
   {
      
		function employee_details()
		 {
		 	
			//print_r($_SESSION); die;
			$this->db->where('EmployeeID',$_SESSION['user_id']);
			$query = $this->db->get('usc_emaployee');
			return $query->result_array();
			$this->db->close();
			
		 }
   }
   

?>