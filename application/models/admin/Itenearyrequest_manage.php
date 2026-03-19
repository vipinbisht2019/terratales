<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Itenearyrequest_manage extends CI_Model
    {
 		function Itenearyrequest_list(){
			
			$this->db->select('*');
			$this->db->from('usc_tour_info_request');
			$q = $this->db->get()->result_array();
			//print_r($q); die;
			return $q; 
			$this->db->close();
		
		}
		 function admin_delete_bulk($id)
			 {
					$this->db->where_in('id ', $id);
					$this->db->delete('usc_tour_info_request');
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 	


		 function admin_activate_bulk($id1,$data)
			 {
	    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_tour_info_request',$data);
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

			  function admin_deactivate_bulk($id1,$data)
			 {

			    			  
					$this->db->where_in('id ', $id1);
					$query = $this->db->update('usc_tour_info_request',$data);
			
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