<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Tour_infodetail_manage extends CI_Model
    {
  	 
		   function tour_info_edit($id)
			   {
			      // Deleteing in Table(usc_faq) of Database(usc)
			    			 
						$this->db->where('tour_id', $id);
						$query = $this->db->get('usc_tour_info_detail');
						return $query->result_array();
						$this->db->close();
					
						
			  }   	
			  
			  public function tour_info_add($data){
			  
			 			
					if($this->db->insert('usc_tour_info_detail', $data))
					 {
					   return $this->db->insert_id();
					 }
					else
					 {
					   return 0;
					 } 
			  
			  
			  }
		

			  public function all_info_details(){
			  
			 		$this->db->where('status','Y');	
					$this->db->where('info_category','usefull_information');
					$query=$this->db->get('usc_info_manager');
					return $query->result_array();
					$this->db->close();
					
			  
			  
			  }
			    public function impo_info_detail(){
			  	
			 		$this->db->where('status','Y');	
					$this->db->where('info_category','important_information');
					$query=$this->db->get('usc_info_manager')->result_array();
					//print_r($query); die;
					return $query;
					$this->db->close();
					
			  
			  
			  }
			  function insert_info($data_box,$Tour_id)
			  {
			  	//echo '<pre>'; print_r($data_box);	die;

		  		   $this->db->where('tour_id', $Tour_id);
 					$this->db->delete('usc_tour_info_detail');


			  	 for($i=0;$i<count($data_box);$i++)
				    { 
					    $data_2=array('info_detail_id' => $data_box[$i],'tour_id ' => $Tour_id); 
					    $query=$this->db->insert('usc_tour_info_detail', $data_2);
				    } 

			  			if($query)
						 {
						   return 1; //$this->db->insert_id();
						 }
					else
						 {
						   return 0;
						 } 
			  }
			
				function allTourInfoDetail($tourId){
				
					$this->db->where('Status','Y');
					$this->db->where('tour_id',$tourId);
					$query=$this->db->get('usc_tour_info_detail')->result_array();
					return $query;
					$this->db->close();
				}
		
		
		   
		 				 
			 		  			 	
	   		 	 
			 
   }
?>