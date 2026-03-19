<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Contact_manage extends CI_Model
    {
 		function contact_list(){
			
			$this->db->select('*');
			$this->db->from('usc_contact');
			$q = $this->db->get()->result_array();
			//print_r($q); die;
			return $q; 
			$this->db->close();
		
		}
		
		
		// ----------------------------------------- deleting multiple  recoderd -------------------------------		  
		 function users_delete_bulk($id)
			 {
			   // Deleteing in Table(usc_admin) of Database(usc)
			    			  
					$this->db->where_in('id', $id);
					$this->db->delete('usc_contact');
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 	
			 
			 
			 
   }
?>