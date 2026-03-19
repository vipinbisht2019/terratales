<?php 
   /**
 
   */
   class Gallary_imagemanager extends CI_Model
   {
      

	  //-----------------------------------------add------------------------------------------------			 
			function gallary_image_add($data)
			 {
			  // Inserting in Table( usc_gallary_morephoto) of Database(usc)
			  
			//  echo "<pre>";
			//  print_r($data);
			//  die();
				 if($this->db->insert('usc_gallary_morephoto', $data))
					 {
					   return 1;
					 }
					else
					 {
					   return 1;
					 } 
			 } 	 
       //------------------------------------view-----------------------------------------------------		
	       
		    function gallary_image_view($id)
			 {
			   // Updateing in Table( usc_gallary_morephoto) of Database(usc)
			    		$this->db->where('gallery_id', $id);
						$this->db->order_by("photo_id","desc");
						$query = $this->db->get('usc_gallary_morephoto');
						return $query->result_array();
						$this->db->close();
				
			 } 
			 
			 
	  //-----------------------------------------add------------------------------------------------			 
			function gallary_image_edit($data,$ids,$tour_IDs11)
			 {
			  // Inserting in Table( usc_gallary_morephoto) of Database(usc)
			//  echo "<pre>";
			 // print_r($data);
			  
			//  echo "<br>";
			//  echo $ids;
			//  die();
					 $this->db->where('photo_id', $ids);
						$query = $this->db->update('usc_gallary_morephoto',$data);
						if($this->db->affected_rows())	
						  {
							 return $tour_IDs11;
						  } else
						 {
							  return 1;
						 }
						
						$this->db->close();
			  
					 
			 } 
			 
	      //------------------------------------Delete-----------------------------------------------------		
	       
		    function gallary_image_delete($id)
			 {
			   // Deleteing in Table( usc_gallary_morephoto) of Database(usc)
			    			  
					$this->db->where('photo_id', $id);
					$this->db->delete('usc_gallary_morephoto');
					 if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }  
						
			 } 	
			 
		 
		 //------------------------------------------ get gallary name ------------------------------------	 	 
			 
		      function get_gallary_name($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('TourName,TourTitle');	  
						$this->db->where('TourId', $id);
						$query = $this->db->get('usc_tourgeneralinfo');
						
					//	echo $this->db->last_query();
					//	die();
						return $query->result_array();
						$this->db->close();
					
						
			  } 	

			function get_gallary_name_edit($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('*');	  
						$this->db->where('photo_id', $id);
						$query = $this->db->get('usc_gallary_morephoto');
						
					//	echo $this->db->last_query();
					//	die();
						return $query->result_array();
						$this->db->close();
					
						
			  } 			  
	   		 	 
			 
   }
   

?>