<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Newsletters_manage extends CI_Model
    {
      
			 
			function news_view()
			 {
			
				$this->db->select('*');
				$this->db->from('usc_newsletter');
				$query = $this->db->get()->result_array();
				return $query;
				$this->db->close;
			 } 	 
			 
			
			function news_delete($id){
			
				
	    		    $this->db->where('id ', $id);
					$this->db->delete('usc_newsletter');
					if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						  {
							  return 0;
						  }  
			
			}
			
			 function admin_delete_bulk($id)
			 {
					$this->db->where_in('id ', $id);
					$this->db->delete('usc_newsletter');
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 		
			 
			
		// ----------------------------------------- activate multiple  recoderd -------------------------------		  
		 function admin_activate_bulk($id1,$data)
			 {
	    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_newsletter',$data);
				/*	
					echo $this->db->last_query();
					die();
					*/
					
					
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 		 
			 
	// ----------------------------------------- deactivate multiple  recoderd -------------------------------		  
		 function admin_deactivate_bulk($id1,$data)
			 {

			    			  
					$this->db->where_in('id ', $id1);
					$query = $this->db->update('usc_newsletter',$data);
			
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