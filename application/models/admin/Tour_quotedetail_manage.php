<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Tour_quotedetail_manage extends CI_Model
    {
  	 
		   function tour_quotes_edit($id)
			   {
			      // Deleteing in Table(usc_faq) of Database(usc)
			    			 
						$this->db->where('tour_id', $id);
						$query = $this->db->get('usc_tour_quotes_details');
						return $query->result_array();
						$this->db->close();
					
						
			  }   	
			  
			  public function tour_quotes_add($data){
			  
			 			
					if($this->db->insert('usc_tour_quotes_details', $data))
					 {
					   return $this->db->insert_id();
					 }
					else
					 {
					   return 0;
					 } 
			  
			  
			  }
			   public function tour_quotes_update($data,$TourId){
			  
			 			$this->db->where('tour_id',$TourId);
			 			$this->db->update('usc_tour_quotes_details', $data);
						
			 			//echo $this->db->last_query(); exit;
					 	$this->db->close();
			  
			  
			  }

			  public function find_tuples($Tour_id)
			  {
			  	$this->db->select('*');
			  	$this->db->where('tour_id',$Tour_id);
			  	$query = $this->db->get('usc_tour_quotes_details')->result_array();
			  	// print_r($query);
			  	 //die;
				if(count($query)>0)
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