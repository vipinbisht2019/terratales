<?php 
   /**
 
   */
   class Experiencesmanage extends CI_Model
   {
      

       //------------------------------------view-----------------------------------------------------		
	       
		    function theams_view($limit,$offset)
			 {
			   // Updateing in Table(usc_theams) of Database(usc)
			    	$this->db->order_by("expid ", "desc");
				   $query = $this->db->get('usc_experiences',$limit,$offset);
                   return $query->result_array();
                  $this->db->close();
				
			 } 
		  //------------------------------------Get toatal record in table for paging-----------------------------------------------------	  
		    function get_tatal()
			 {
			   // Updateing in Table(usc_flash) of Database(usc)
			    
				   $query = $this->db->get('usc_experiences');
				   return $query->num_rows();
                   $this->db->close();
				
			 }  	 
			 
	      //------------------------------------Delete-----------------------------------------------------		
	       
		    function theams_delete($id)
			 {
			   // Deleteing in Table(usc_theams) of Database(usc)
			    			//  echo $id; die;
					$this->db->where('expid', $id);
					$this->db->delete('usc_experiences');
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
	       
		    function theams_edit($id)
			   {
			      // Deleteing in Table(usc_theams) of Database(usc)
			    			  
						$this->db->where('expid ', $id);
						$query = $this->db->get('usc_experiences');
						return $query->result_array();
						$this->db->close();
					
						
			  } 		 
	   
	     //------------------------------------edit date-----------------------------------------------------		
	       
		    function theams_edit_data($data,$id)
			  {
			     // Deleteing in Table(usc_theams) of Database(usc)
			/*	 echo $id;
				 echo "<br>";
			    			  echo "<pre>";
							  print_r($data);
							  die; */
						$this->db->where('expid ', $id);
						$query = $this->db->update('usc_experiences',$data);
						$this->db->close();
			  } 
			  
			  
			  
			  
			  // ----------------------------------------- deleting multiple  recoderd -------------------------------		  
		 function admin_delete_bulk($id)
			 {
			   // Deleteing in Table(usc_theams) of Database(usc)
			    			  
					$this->db->where_in('expid ', $id);
					$this->db->delete('usc_experiences');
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
			   // Deleteing in Table(usc_theams) of Database(usc)
			    			  
					$this->db->where_in('expid ', $id1);
					$query = $this->db->update('usc_experiences',$data);
					
					
					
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
			   // Deleteing in Table(usc_theams) of Database(usc)
			    			  
					$this->db->where_in('expid ', $id1);
					$query = $this->db->update('usc_experiences',$data);
					
					
					
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 		
			 
			 function theams_add($data){
			 	
			 	$query =  $this->db->insert('usc_experiences',$data);
				if($query)	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
			 	$this->db->close();
 
			 
			 } 				 
			 		  			 	
	   		 	 
			 
   }
?>