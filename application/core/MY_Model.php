<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class MY_model extends CI_Model 
 {
 
	  function navigation()
		{	
			
				// Parent Menu
			    $this->db->select('*');	
				$this->db->where('ParentID', '0');				
				$this->db->where('hotel_tour', 'hotel');
				$this->db->order_by("Ordering", "asc");
			    $this->db->where('IsActive', 'Y');
				$this->db->where('view', 'Y');
				$query = $this->db->get('usc_menu');
				$i = 0;
			
			 foreach($query->result() as $row)
				{
			
					$parentitem[$i]['MenuID'] = $row->MenuID;
					$parentitem[$i]['MenuName'] = $row->MenuName;
					$parentitem[$i]['AssociatedId'] = $row->MenuTitle;
					// $parentitem[$i]['MenuTitle'] = $row->MenuTitle;
		        	// $parentitem[$i]['ParentID'] = $row->ParentID;
					// $parentitem[$i]['MenuImage'] = $row->menu_image;
					// $parentitem[$i]['MenuDescription'] = $row->menu_description;
					$MID=$row->MenuID;
				
					if($MID!=3 && $MID!=4)
					 {
							
							$this->db->select('*');	
							$this->db->order_by('Ordering', 'asc');
							$this->db->where('IsActive', 'Y');
							$this->db->where('view', 'Y');
							$this->db->where('ParentID', $parentitem[$i]['MenuID']);
							$subquery = $this->db->get('usc_menu');
					
							$sub = 0;
					
									foreach($subquery->result() as $row)
										{
								
											$parentitem[$i]['child'][$sub]['MenuID']= $row->MenuID;
											$parentitem[$i]['child'][$sub]['MenuName'] = $row->MenuName;
											$parentitem[$i]['child'][$sub]['AssociatedId'] = $row->MenuTitle;
											// $parentitem[$i]['child'][$sub]['MenuTitle'] = $row->MenuTitle;
											// $parentitem[$i]['child'][$sub]['ParentID'] = $row->ParentID;
											// $parentitem[$i]['child'][$sub]['MenuImage'] = $row->menu_image;
											// $parentitem[$i]['child'][$sub]['MenuDescription'] = $row->menu_description;
											$sub++;
										}
										
										
										
						
					}
					
					if($MID==3){
					
						$this->db->select('HotelId, HotelName')
													 ->where('Status','Y')
													 ->where('hoteltypeId',20)
													 ->order_by('SortOrder');
							$querydesti=$this->db->get('usc_hoteles');
							
							  $sub = 0;
							  
							  foreach($querydesti->result() as $row)
							  {
							  	$HotelName = str_replace(' ', '-', $row->HotelName);
								//$locationsName = ucwords($locationName);
								$parentitem[$i]['child'][$sub]['MenuID']= $row->HotelId;
								$parentitem[$i]['child'][$sub]['MenuName'] = $row->HotelName;
								$parentitem[$i]['child'][$sub]['AssociatedId'] = $HotelName;
								
								$sub++;
							  
							  }
					
					}
					
						if($MID==4){
					
						$this->db->select('HotelId, HotelName')
													 ->where('Status','Y')
													 ->where('hoteltypeId',21)
													 ->order_by('SortOrder');
							$querydesti=$this->db->get('usc_hoteles');
							
							  $sub = 0;
							  
							  foreach($querydesti->result() as $row)
							  {
							  	$HotelName = str_replace(' ', '-', $row->HotelName);
								//$locationsName = ucwords($locationName);
								$parentitem[$i]['child'][$sub]['MenuID']= $row->HotelId;
								$parentitem[$i]['child'][$sub]['MenuName'] = $row->HotelName;
								$parentitem[$i]['child'][$sub]['AssociatedId'] = $HotelName;
								
								$sub++;
							  
							  }
					
					}
				 			
					
								 $i++;
				} // end main foreach
			
			//echo '<pre>';	print_r($parentitem); die;
			
				return $parentitem;
			} 
			
			
		
	  function navigation_tour()
		{	
			
				// Parent Menu
			    $this->db->select('*');	
				$this->db->where('ParentID', '0');						
				$this->db->where('hotel_tour', 'tour');
				$this->db->order_by("Ordering", "asc");
			    $this->db->where('IsActive', 'Y');
				$this->db->where('view', 'Y');
				$query = $this->db->get('usc_menu');
				$i = 0;
			$parentitem_tour=array();
			 foreach($query->result() as $rows)
				{
			
					$parentitem_tour[$i]['MenuID'] = $rows->MenuID;
					$parentitem_tour[$i]['MenuName'] = $rows->MenuName;
					$parentitem_tour[$i]['AssociatedId'] = $rows->AssociatedId;
					$parentitem_tour[$i]['MenuTitle'] = $rows->MenuTitle;
		        	$parentitem_tour[$i]['ParentID'] = $rows->ParentID;
					$parentitem_tour[$i]['MenuImage'] = $rows->menu_image;
					$parentitem_tour[$i]['MenuDescription'] = $rows->menu_description;					
					$parentitem_tour[$i]['URL'] = $rows->URL;
					$MID=$rows->MenuID;
					//echo "<pre>"; print_r($parentitem_tour);
		
										
					if($MID==10){
						
						$this->db->select('locationsId, locationsName,menu_image,location_menudescription,location_url,Description')
													 ->where('Status','Y')
													 ->where('IsViewInMenu', 'N')
													 ->where_in('locationsId',['1','2'])
													 ->where('ParentID','0')
													 ->order_by('SortOrder');
							$querydesti=$this->db->get('usc_locations');
							
							  $sub = 0;
							 // echo $this->db->last_query(); die;
							  foreach($querydesti->result() as $row)
							  {
								 // echo "<pre>"; print_r($row); 
							  	$locationName = str_replace(' ', '-', $row->locationsName);
								$locationsName = $locationName;								
								
								$url = $rows->URL;
							//	$destinationName =  $rows->MenuName;
								
								
								$parentitem_tour[$i]['child'][$sub]['location_url'] = $row->location_url;
								$locations = $row->location_url;
								
							//	$locationName22 = $row->locationName;
								
								$parentitem_tour[$i]['child'][$sub]['MenuID']= $row->locationsId;
								$parentitem_tour[$i]['child'][$sub]['MenuName'] = $row->locationsName;
								$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = $url.'/'.$locations;
//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'destination/destination_list/'.$destinationName.'/'.$locations;	
	//$row->AssociatedId;
								$parentitem_tour[$i]['child'][$sub]['MenuTitle'] = $row->locationsId;
								$parentitem_tour[$i]['child'][$sub]['ParentID'] = $row->locationsId;      // not need in sub menu
								$parentitem_tour[$i]['child'][$sub]['MenuImage'] = $row->menu_image;
								$parentitem_tour[$i]['child'][$sub]['MenuDescription'] = $row->location_menudescription;	
								
								
								$sub++;
							
							  }
					
					}
					
						if($MID==11){
											
						
							$this->db->select('locationsId, locationsName,menu_image,location_menudescription,location_url,Description');
							 $this->db->where('Status','Y');
							 $this->db->where('IsViewInMenu', 'N');	
							// ->where_not_in('locationsId',1,2)
							 $this->db->where_not_in('locationsId',['1','2']);
							// $this->db->where('ParentID','0');
							$this->db->order_by('SortOrder');
							$querydesti=$this->db->get('usc_locations');
							
							  $sub = 0;
						//	  $subchild = 0;
							 // echo $this->db->last_query(); die;
							  foreach($querydesti->result() as $row)
							  {
								 // echo "<pre>"; print_r($row); 
							  	$locationName = str_replace(' ', '-', $row->locationsName);
								$locationsName = $locationName;
								
								
								$url = $rows->URL;
								
							//	$destinationName =  $rows->MenuName;
								
								$parentitem_tour[$i]['child'][$sub]['location_url'] = $row->location_url;
								$locations = $row->location_url;
								
							//	$locationName22 = $row->locationName;
								
								$parentitem_tour[$i]['child'][$sub]['MenuID']= $row->locationsId;
								$parentitem_tour[$i]['child'][$sub]['MenuName'] = $row->locationsName;
								
								$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = $url.'/'.$locations;
			//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'destination/destination_list/'.$destinationName.'/'.$locations;
				
				//$row->AssociatedId;
								$parentitem_tour[$i]['child'][$sub]['MenuTitle'] = $row->locationsId;
								$parentitem_tour[$i]['child'][$sub]['ParentID'] = $row->locationsId;      // not need in sub menu
								$parentitem_tour[$i]['child'][$sub]['MenuImage'] = $row->menu_image;
								$parentitem_tour[$i]['child'][$sub]['MenuDescription'] = $row->location_menudescription;	
								
								/*													
									$this->db->select('utg.*,ul.*');
									$this->db->from('usc_tourgeneralinfo as utg');
									$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
									$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
									$this->db->where('tl.locationsId',$parentitem_tour[$i]['child'][$sub]['MenuID']);
									$this->db->where('utg.Status','Y');	
								
													
									$querymovement=$this->db->get();
											
											  $kk = 0;
											  foreach($querymovement->result() as $rows)
											  {
												
												$parentitem_tour[$i]['child'][$sub]['location_url'] = $row->location_url;
												$locations2 = $rows->location_url;
												
											//	$movements = $rows->movement;
											//	$movements2 = strtolower($movements);
												
										$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['TourId']= $rows->TourId;
										$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['TourName'] = $rows->TourName;
		$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['tour_slug'] = 'destination/tour/'.$locations2;  //$row->AssociatedId;
										$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['TourTitle'] = $rows->TourTitle;
									//	$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['movement'] = $rows->movement;      // not need in sub menu	
										
										$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['MenuID'] = $row->locationsId;
										$parentitem_tour[$i]['child'][$sub]['subchild'][$kk]['MenuName'] = $row->locationsName; 		
													$kk++;
											  }
											  
								
								*/
								
								$sub++;
							//	$subchild++;
							  }
					
					}
					
					
					
												
					if($MID==13){
						
							$this->db->select('*');
							$this->db->from('usc_experiences');
							$this->db->where('Status','Y');
							$this->db->where('IsViewInMenu', 'Y');
							$this->db->order_by('SortOrder','asc');
							$querydesti=$this->db->get();
							
							  $sub = 0;
							foreach($querydesti->result() as $row)
							  {
								 
							  	$locationName = str_replace(' ', '-', $row->expname	);
								$expname	 = $locationName;								
								
								$urls = $rows->URL;								
								
								$parentitem_tour[$i]['child'][$sub]['location_url'] = $row->url;
								$locations = $row->url;
								
							//	$locationName22 = $row->locationName;
								
								$parentitem_tour[$i]['child'][$sub]['expid']= $row->expid;
								$parentitem_tour[$i]['child'][$sub]['MenuName'] = $row->expname	;
								$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'experiences/'.$locations;
//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'destination/destination_list/'.$destinationName.'/'.$locations;	
	//$row->AssociatedId;								
								$parentitem_tour[$i]['child'][$sub]['url'] = $row->url;
								$parentitem_tour[$i]['child'][$sub]['Description'] = $row->Description;	
								$parentitem_tour[$i]['child'][$sub]['Photo'] = $row->Photo;	
																
								$sub++;
							
							  }					
					}
					
													
					if($MID==14){
						
							$this->db->select('*');
							$this->db->from('usc_glimpses_of_india');
							$this->db->where('Status','Y');
							$this->db->where('IsViewInMenu', 'Y');
							$this->db->order_by('SortOrder','asc');
							$querydesti=$this->db->get();
							
							  $sub = 0;
							foreach($querydesti->result() as $row)
							  {
								 
							  	$locationName = str_replace(' ', '-', $row->name	);
								$name = $locationName;								
								
								$urls = $rows->URL;								
								
								$parentitem_tour[$i]['child'][$sub]['location_url'] = $row->url;
								$locations = $row->url;
								
							//	$locationName22 = $row->locationName;
								
								$parentitem_tour[$i]['child'][$sub]['id']= $row->id;
								$parentitem_tour[$i]['child'][$sub]['MenuName'] = $row->name	;
								$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'glimpsesofindia/'.$locations;
//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'destination/destination_list/'.$destinationName.'/'.$locations;	
	//$row->AssociatedId;								
								$parentitem_tour[$i]['child'][$sub]['url'] = $row->url;
								$parentitem_tour[$i]['child'][$sub]['desc1'] = $row->desc1;	
								$parentitem_tour[$i]['child'][$sub]['smallimage'] = $row->smallimage;
								$parentitem_tour[$i]['child'][$sub]['galleryimage1'] = $row->galleryimage1;	
																
								$sub++;
							
							  }
					
					}					
										
						 $i++;
				} // end main foreach
			
		//	echo '<pre>';	print_r($parentitem_tour); die;
			
				return $parentitem_tour;
			} 	
			
			
	 
	public function destimenu(){
		
		    $this->db->select('locationsId, locationsName')
													 ->where('Status','Y')
													 ->order_by('SortOrder');
				$query=$this->db->get('usc_locations');
				return $query->result_array();
				$this->db->close();
		
	
	}
	 
//  -------------------------------- get footer menu dynamically -----------------------------	

	 public function facilities_footer()
		  {
				$this->db->select('');
			    $this->db->from('usc_locations');
				$this->db->where('ParentID',0);
				$query = $this->db->get()->result_array();
				return $query;		
				
			 }	
    //---------------------------------------------------- function get about text for footer ------------------------------------------	
	
	   public function aboutus_footer()
	      {
		         $this->db->select('page_name,page_id,page_description');		  
				$this->db->where('page_id', '91');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
		  
		  }		 
	 
	
} // --------------------- end class--------------------------------------


?>
