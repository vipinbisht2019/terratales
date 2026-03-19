<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Info_detailmanager_Page extends CI_Model
    {
  	 
  	 		function info_view()
			   {
			      // Deleteing in Table(usc_faq) of Database(usc)
			    			 
						
						$query = $this->db->get('usc_info_manager')->result_array();
						// print_r($query);
						// die;
						return $query;
						$this->db->close();
					
						
			  }   	
		   function info_edit($id)
			   {
			      // Deleteing in Table(usc_faq) of Database(usc)
			    			 
						$this->db->where('id', $id);
						$query = $this->db->get('usc_info_manager')->result_array();
						//echo $this->db->last_query(); die;
						return $query;
						$this->db->close();
					
						
			  }   	
			    function info_edit_detail($data,$id)
			   {
			      // Deleteing in Table(usc_faq) of Database(usc)
			    			 
						$this->db->where('id', $id);
						$query = $this->db->update('usc_info_manager',$data);
						//echo $this->db->last_query(); die;
						return $query;
						$this->db->close();
					
						
			  }   	
			  
			  public function info_add($data){
			  
			 			
					if($this->db->insert('usc_info_manager', $data))
					 {
					   return $this->db->insert_id();
					 }
					else
					 {
					   return 0;
					 } 
			  
			  
			  }


			  function locations_delete($id)
			 {
			   // Deleteing in Table(usc_locations) of Database(usc)
			    			  
					$this->db->where('id', $id);
					$this->db->delete('usc_info_manager');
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
			   // Deleteing in Table(usc_locations) of Database(usc)
			    	//	print_r($id); die;	  
					$this->db->where_in('id', $id);
					$this->db->delete('usc_info_manager');
					//echo $this->db->last_query(); die;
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
			   // Deleteing in Table(usc_locations) of Database(usc)
			    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_info_manager',$data);
					
					
					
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
			   // Deleteing in Table(usc_locations) of Database(usc)
			    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_info_manager',$data);
					
					
					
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