<?php 
   /**
 
   */
   class Videoslidersmanage extends CI_Model
   {
      

	  //-----------------------------------------add------------------------------------------------			 
			function sliders_add($data)
			 {
			  // Inserting in Table(usc_flash) of Database(usc)
			  
				 if($this->db->insert('usc_slider_video', $data))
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
			   // Updateing in Table(usc_flash) of Database(usc)
			    
				   $query = $this->db->get('usc_slider_video',$limit,$offset);
                   return $query->result_array();
                  $this->db->close();
				
			 } 
	     //------------------------------------Get total record for paging -----------------------------------------------------				 
	   function get_tatal()
			 {
			   // Updateing in Table(usc_flash) of Database(usc)
			    
				   $query = $this->db->get('usc_slider_video');
				   return $query->num_rows();
                   $this->db->close();
				
			 }  
			 		 
			 
	      //------------------------------------Delete-----------------------------------------------------		
	       
		    function sliders_delete($id)
			 {
			   // Deleteing in Table(usc_flash) of Database(usc)
			    			  
					$this->db->where('id', $id);
					$this->db->delete('usc_slider_video');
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
			      // Deleteing in Table(usc_flash) of Database(usc)
			    			  
						$this->db->where('id', $id);
						$query = $this->db->get('usc_slider_video');
						return $query->result_array();
						$this->db->close();
					
						
			  } 		 
	   
	     //------------------------------------edit date-----------------------------------------------------		
	       
		    function sliders_edit_data($data,$id)
			  {
			      // print_r($data);
			      // print_r($id);
			      // die;
						$this->db->where('id',$id);
						$query = $this->db->update('usc_slider_video',$data);
						$this->db->close();
			  } 
			  
		########################################################################################################################################
		################################################  Bulk Action activate, deactivate and delete ##########################################
		#########################################################################################################################################  	
		
		// ----------------------------------------- deleting multiple  recoderd -------------------------------		  
		 function admin_delete_bulk($id)
			 {
			   // Deleteing in Table(usc_flash) of Database(usc)
			    			  
					$this->db->where_in('id', $id);
					$this->db->delete('usc_slider_video');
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
			   // Deleteing in Table(usc_flash) of Database(usc)
			    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_slider_video',$data);
					
					
					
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
			   // Deleteing in Table(usc_flash) of Database(usc)
			    			  
					$this->db->where_in('id', $id1);
					$query = $this->db->update('usc_slider_video',$data);
					
					
					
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