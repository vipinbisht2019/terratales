<?php 
   /**
 
   */
   class Hotelslidersmanage extends CI_Model
   {
      

	  //-----------------------------------------add------------------------------------------------			 
			function sliders_add($data)
			 {
			  // Inserting in Table(usc_flashhotel) of Database(usc)
			//  echo "<pre>"; print_r($data); die;
				 if($this->db->insert('usc_flashhotel', $data))
					 {
					   return 1;
					 }
					else
					 {
					   return 1;
					 } 
			 } 	 
       //------------------------------------view-----------------------------------------------------		
	       
		    function sliders_view($limit,$offset)
			 {
			   // Updateing in Table(usc_flashhotel) of Database(usc)
			    
				   $query = $this->db->get('usc_flashhotel',$limit,$offset);
                   return $query->result_array();
                  $this->db->close();
				
			 } 
	     //------------------------------------Get total record for paging -----------------------------------------------------				 
	   function get_tatal()
			 {
			   // Updateing in Table(usc_flashhotel) of Database(usc)
			    
				   $query = $this->db->get('usc_flashhotel');
				   return $query->num_rows();
                   $this->db->close();
				
			 }  
			 		 
			 
	      //------------------------------------Delete-----------------------------------------------------		
	       
		    function sliders_delete($id)
			 {
			   // Deleteing in Table(usc_flashhotel) of Database(usc)
			    			  
					$this->db->where('Flashhotel_Id', $id);
					$this->db->delete('usc_flashhotel');
					 if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }  
						
			 } 		 
			 
		  //------------------------------------edit view-----------------------------------------------------		
	       
		    function sliders_edit($id)
			   {
			      // Deleteing in Table(usc_flashhotel) of Database(usc)
			    			  
						$this->db->where('Flashhotel_Id', $id);
						$query = $this->db->get('usc_flashhotel');
						return $query->result_array();
						$this->db->close();
					
						
			  } 		 
	   
	     //------------------------------------edit date-----------------------------------------------------		
	       
		    function sliders_edit_data($data,$id)
			  {
			     // Deleteing in Table(usc_flashhotel) of Database(usc)
			    	//		  echo "<pre>"; print_r($data); die;
						$this->db->where('Flashhotel_Id', $id);
						$query = $this->db->update('usc_flashhotel',$data);
						$this->db->close();
			  } 
			  
		########################################################################################################################################
		################################################  Bulk Action activate, deactivate and delete ##########################################
		#########################################################################################################################################  	
		
		// ----------------------------------------- deleting multiple  recoderd -------------------------------		  
		 function admin_delete_bulk($id)
			 {
			   // Deleteing in Table(usc_flashhotel) of Database(usc)
			    			  
					$this->db->where_in('Flashhotel_Id', $id);
					$this->db->delete('usc_flashhotel');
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
			   // Deleteing in Table(usc_flashhotel) of Database(usc)
			    			  
					$this->db->where_in('Flashhotel_Id', $id1);
					$query = $this->db->update('usc_flashhotel',$data);
					
					
					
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
			   // Deleteing in Table(usc_flashhotel) of Database(usc)
			    			  
					$this->db->where_in('Flashhotel_Id', $id1);
					$query = $this->db->update('usc_flashhotel',$data);
					
					
					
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