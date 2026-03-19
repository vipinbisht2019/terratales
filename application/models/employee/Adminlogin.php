<?php 
   /**
  
  
   */
   class Adminlogin extends CI_Model
   {
      
	 
			function auth($username_admin,$password_admin)
			  {
			    				
					$q = $this->db->where(['UserName' => $username_admin, 'Password' => $password_admin])
							->get('usc_emaployee');
								
					if ($q->num_rows()) {
					 return $q->row()->EmployeeID ;
						
					 } else {
					
						 return 0;
				}
			   }
   }
   

?>