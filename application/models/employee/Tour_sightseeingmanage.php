<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
class Tour_sightseeingmanage extends CI_Model
   {

		public function tour_itinerary_sight($id)
			      {
			          
								$this->db->select('ItenaryDay, ItineraryTitle,ItenaryDay,category_id,city_id') 	
											->from('usc_touritinerary')
											->where('TourId', $id)
											->order_by('ItenaryDay');
															
								$query = $this->db->get();
								 //echo $this->db->last_query();
								return $query->result_array();
								$this->db->close();
			       }   
		   
		
 //------------------------------------edit view-----------------------------------------------------		
	       
	 public  function tour_sightseeing_edit($id)
			   {
			   
			     	$this->db->select('ItenaryDay, ItineraryTitle, city_id') 	
											->from('usc_touritinerary')
											->where('TourId', $id)
											->order_by('ItenaryDay');
															
								$query = $this->db->get();
							    $data_s=array();
								  $i=0;
							   foreach($query->result_array() as $ival)
							       {
								        $SetNumber=$ival['ItenaryDay'];
			                            $this->db->select('SightName, SetNumber, Description,Images') 		  
												 ->where('TourId', $id)
												 ->where('SetNumber', $SetNumber)
												 ->order_by('SNO' , 'asc');
										 $query = $this->db->get('usc_toursight');
										             $j=0;
										        foreach($query->result_array() as $sval)
												    {
													    $data_s[$i][$j]['SightName']=$sval['SightName'];
														$data_s[$i][$j]['SetNumber']=$sval['SetNumber'];
														$data_s[$i][$j]['Description']=$sval['Description'];
														$data_s[$i][$j]['Images']=$sval['Images'];
														$j++;
													
													}
													
													$i++;
										
								   }		
										
										  return $data_s;
										$this->db->close();
					
			  } 		 
	   
 //--------------------------------------------first delete ------------------------------------------------------
			       
			public function tour_itinerary_delete($id)
				 {
					 // Deleteing in Table(usc_hoteles) of Database(usc)
								  
						$this->db->where('TourID', $id);
						$this->db->delete('usc_toursight');
						$sql = $this->db->last_query();
							// $this->db->close();
					  
							
				 }	
			  
 //---------------------------------------------Then insert-----------------------------------------------------
		   public function tour_itinerary_add($data)
			  {
			     // Inserting in Table(usc_hoteles) of Database(usc)
				 if($this->db->insert('usc_toursight', $data))
					 {
					   return $this->db->insert_id();
					 }
					else
					 {
					   return 0;
					 } 
		       } 	
 		 	 
    }
?>