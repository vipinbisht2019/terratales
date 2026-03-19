<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');

class Home_page extends MY_Model
  {

		 			
// ---------------------------------------- get slieder data ------------------------------------------------------			  
	  	 public function gaetdata_sliders()
		     {
				$this->db->select('Heading,SmallDesc,BigDesc,Image,WebLink,SortOrder');		  
				$this->db->where('Status', 'Y');
				$this->db->order_by("SortOrder", "asc");
				$query = $this->db->get('usc_flash'); 
				return $query->result_array();
				$this->db->close();
			 }	   

			 public function video_slider()
		     {
				$this->db->select('Heading,SmallDesc,BigDesc,video,SortOrder');		  
				$this->db->where('Status', 'Y');
				$this->db->order_by("SortOrder", "asc");
				$query = $this->db->get('usc_slider_video'); 
				return $query->result_array();
				$this->db->close();
			 }	   
// ---------------------------------------- get home welcome ------------------------------------------------------			  
		  public function home_welcome_text()
		    {
			
			    $this->db->select('page_name,PageTitle,page_description,meta_title,meta_keyword,meta_description');		  
				$this->db->where('page_id', '51');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
			
			}	
		

		public function home_tours()
		  {
		    error_reporting(0);
		      $this->db->select('tgen.TourId, tgen.TourName, tgen.NoofDay, tgen.NoofNight, tgen.Rating, tgen.SortOrder, tgen.Image, tgen.Status')
			           ->from('usc_tourgeneralinfo as tgen',20,0)
							//->group_by('tgen.TourId')
				           // ->join("usc_regions as resion", "tgen.RId = resion.RId", 'left')
						    //->join("usc_theams as theams", "tgen.TheamsId = theams.TheamsId", 'left')
						    //->join("usc_locations as locations", "tgen.locationsId = locations.locationsId", 'left')
						   // ->join("usc_tour_price as price", "price.TourId = tgen.TourId", 'left')
						->where('TourType','T')
						->where('Status','Y')
						->order_by("tgen.SortOrder", "asc");
				   $query = $this->db->get();
				    $i=0;
					$data_arr=array();
				   foreach($query->result_array() as $tval)
					   {
								$data_arr[$i]['TourId']=$tval['TourId'];   
								$data_arr[$i]['TourName']=$tval['TourName']; 
								$data_arr[$i]['NoofDay']=$tval['NoofDay']; 
								$data_arr[$i]['NoofNight']=$tval['NoofNight'];  
								$data_arr[$i]['Rating']=$tval['Rating']; 
								$data_arr[$i]['SortOrder']=$tval['SortOrder'];  
								$data_arr[$i]['Image']=$tval['Image'];  
								$data_arr[$i]['Status']=$tval['Status']; 
							  //--------------------------------------------------- get coupon details ----------------------------------
							        $tour_id=$tval['TourId'];
									$currentdate=date('Y-m-d');	    			  
									
									$this->db->where('TourId', $tour_id);
									$this->db->where('Status', 'Y');
									$this->db->where('StartDate<=', $currentdate);
									$this->db->where('EndDate>=', $currentdate);
									$this->db->order_by('CouponPrice', 'desc');
									$this->db->limit(1,0);
									$query_coupon1 = $this->db->get('usc_coupon');	
									$coupon_arr=$query_coupon1->result_array();
									
							
									
								    $data_arr[$i]['CouponPrice']=$coupon_arr[0]['CouponPrice']; 
								
								
								        
					     
						 $i++;
					   } 
					
					 return $data_arr;
					
					$this->db->close(); 
		  }	
	//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------	
	//--------------------------------------------------------------------------------------------------------------------------------------------------------------------------	 
    
        		public function home_holidays()
				  {
		      
									error_reporting(0);
									$this->db->select('tgen.TourId, tgen.TourName, tgen.NoofDay, tgen.NoofNight, tgen.Rating, tgen.SortOrder, tgen.Image, tgen.Status')
											->from('usc_tourgeneralinfo as tgen')
											->where('TourType','H')
											->where('Status','Y')
											->limit(3,0)
											->order_by("tgen.SortOrder", "asc");
									$query = $this->db->get();
									$i=0;
									$data_arr=array();
									foreach($query->result_array() as $tval)
									{
										$data_arr[$i]['TourId']=$tval['TourId'];   
										$data_arr[$i]['TourName']=$tval['TourName']; 
										$data_arr[$i]['NoofDay']=$tval['NoofDay']; 
										$data_arr[$i]['NoofNight']=$tval['NoofNight'];  
										$data_arr[$i]['Rating']=$tval['Rating']; 
										$data_arr[$i]['SortOrder']=$tval['SortOrder'];  
										$data_arr[$i]['Image']=$tval['Image'];  
										$data_arr[$i]['Status']=$tval['Status']; 
									  //--------------------------------------------------- get coupon details ----------------------------------
											$tour_id=$tval['TourId'];
											$currentdate=date('Y-m-d');	    			  
											
											$this->db->where('TourId', $tour_id);
											$this->db->where('Status', 'Y');
											$this->db->where('StartDate<=', $currentdate);
											$this->db->where('EndDate>=', $currentdate);
											$this->db->order_by('CouponPrice', 'desc');
											$this->db->limit(1,0);
											$query_coupon1 = $this->db->get('usc_coupon');	
											$coupon_arr=$query_coupon1->result_array();
											
									
											
											$data_arr[$i]['CouponPrice']=$coupon_arr[0]['CouponPrice']; 
										    $i++;
									} 
					
					     return $data_arr;
					 $this->db->close(); 
		  }
   

		

		 // ---------------------------------------- get home welcome ------------------------------------------------------			  
		  public function home_hotel_text()
		    {
			
			    $this->db->select('page_name,PageTitle,page_description,meta_title,meta_keyword,meta_description');		  
				$this->db->where('page_id', '106');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
			
			} 
		  
		  
		public function home_hotels()
		  {
			 $this->db->from('usc_hoteltype as htype',6,0)
				      ->join("usc_hoteles as hotel", "htype.hoteltypeId = hotel.hoteltypeId")
					  //->where('hotel.Status > ','Y')
				     ->order_by("hotel.SortOrder", "asc");
				$query = $this->db->get();
				return $query->result_array();
				$this->db->close();
		  
		  }	
		
		 // ---------------------------------------- get Vihicles ------------------------------------------------------			  
		  public function home_vehicle_text()
		    {
			
			    $this->db->select('page_name,PageTitle,page_description,meta_title,meta_keyword,meta_description');		  
				$this->db->where('page_id', '115');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
			
			}   
			
	     
		  // ---------------------------------------- Get Car category to view in home ------------------------------------------------------			  
		  public function home_carhome_category()
		    {
			
			        $this->db->order_by("SortOrder", "asc");
					$this->db->where("IsViewInMenu", "Y");
				    $query = $this->db->get('usc_cartourcategories',2,0);
                    return $query->result_array();
                    $this->db->close();
			}  
			
		 // ---------------------------------------- get buses temppo Hire ---------------------------------------------------------------------			  
		  public function home_buses_temppo()
		    {
			
			    $this->db->select('page_name,PageTitle,page_description,header_image');		  
				$this->db->where('page_id', '113');
				$this->db->or_where('page_id', '114');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
			
			} 
			
				 // ---------------------------------------- get buses temppo Hire ---------------------------------------------------------------------			  
		  public function home_bestprice_text()
		    {
			
			    $this->db->select('page_name,PageTitle,page_description,header_image');		  
				$this->db->where('page_id', '116');
				$this->db->or_where('page_id', '117');
				$this->db->or_where('page_id', '118');
				$this->db->order_by("page_id", "asc");
				$query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();
			
			}	  
	 // ---------------------------------------- get home gallary letest 2  ------------------------------------------------------------			
	    public function home_sponsor()
		    {
			   
			    $this->db->select('photo,name');		  
				$this->db->where('status', 'Y');
				$this->db->order_by("id", "desc");
	   		    $query = $this->db->get('usc_clients'); 
				return $query->result_array();
				$this->db->close();
			
			}	
	   	 // ---------------------------------------- get home gallary letest 2  ------------------------------------------------------------			
	    public function buses_routes_city()
		    {
			   
			    $this->db->select('CityId,CityName');		  
				$this->db->where('Status', 'Y');
				$this->db->order_by("CityName", "asc");
	   		    $query = $this->db->get('usc_buses_city'); 
				return $query->result_array();
				$this->db->close();
			
			}		
			
		// ------------------------------------------- Tourtours location for search --------------------------------------	
													
        public function tours_city()
		    {
			   
			    $this->db->select('locationsId, locationsName');		  
				$this->db->where('Status', 'Y');
				$this->db->order_by("locationsName", "asc");
	   		    $query = $this->db->get('usc_locations'); 
				return $query->result_array();
				$this->db->close();
			
			}
			
		public function tour_travel()
		    {
			    
				$this->db->where('page_id', '27');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
    	public function about_mta()
		    {
			    
				$this->db->where('page_id', '28');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			}
			
		public function tour_home(){
				
				date_default_timezone_set("Asia/Kolkata");
				
				$this->db->select('thi.*,ul.locationsId,locationsName');
				$this->db->from('usc_tourgeneralinfo as thi');
				$this->db->join('usc_tour_location as utl','thi.TourId = utl.TourId','left');
				$this->db->join('usc_locations as ul','ul.locationsId = utl.locationsId','left');
				$this->db->where('thi.IsView', 'Y');
				$this->db->where('thi.Status', 'Y');
				$this->db->limit(8, 0);				
	   		    $query = $this->db->get()->result_array();
	   		    foreach($query as $key => $departValue){


	   		    	$this->db->select('*');
	   		    	$this->db->from('usc_tourgeneral_depatureinfo');
	   		    	$this->db->where('tour_id',$departValue['TourId']);		
					$this->db->limit(1);
	   		    	$query[$key]['tourDepartList'] = $this->db->get()->result_array();


	   		    } 
				   //echo $this->db->last_query(); die;
				   //echo '<pre>'; print_r($query);die;
			
				return $query;
				$this->db->close();
			
		}
		
		public function home_adventure(){
								
				$this->db->where('Status', 'Y');
				$this->db->order_by("SortOrder", "asc");
	   		    $query = $this->db->get('usc_gallery'); 
				return $query->result_array();
				$this->db->close();
			
		}
		
		public function home_destigallery(){
				
				$this->db->select('locationsId,locationsName,ParentID,location_url,Photo,home_image');				
				$this->db->where('Status', 'Y');
				$this->db->where('IsView', 'Y');
				$this->db->order_by("SortOrder", "asc");
				//$this->db->limit('6');
	   		    $query = $this->db->get('usc_locations'); 
				return $query->result_array();
				$this->db->close();
			
		}
		
		public function home_destination(){
								
				$this->db->where('Status', 'Y');
				$this->db->where('ParentID', '0');
				$this->db->order_by("SortOrder", "asc");
	   		    $locationParentList = $this->db->get('usc_locations')->result_array();
				
				//$locationChildList = array(); 
				
				/*foreach($locationParentList as $key => $locationParentListValue){
				
					$this->db->where('Status', 'Y');
					$this->db->where('ParentID', $locationParentListValue['locationsId']);
					$this->db->order_by("SortOrder", "asc");
					$locationParentList[$key]['locationChildList'] = $this->db->get('usc_locations')->result_array(); 
										
				}
				*/
				$result = array('locationParentList' => $locationParentList);
				//print_r($result); die;
				//echo $this->db->last_query();
				return $result;
				$this->db->close();
			
		}
		
		public function home_theme(){
								
				$this->db->where('Status', 'Y');
				$this->db->order_by("SortOrder", "asc");
	   		    $query = $this->db->get('usc_theams'); 
				return $query->result_array();
				$this->db->close();
			
		}
		
		public function banner_home()
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_flash');
				$this->db->where('Status', 'Y');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 
				
			}
			
			public function about_home()
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_static_pages');
				$this->db->where('page_id', 16);
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 
				
			}
		
			 public function popular_itinerary()
		     {
				 
						$this->db->select('utg.*,ul.*,tl.*');
						$this->db->from('usc_tourgeneralinfo as utg');
						$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','inner');				
						$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','inner');
						$this->db->where('utg.Status','Y');								
						$this->db->where('utg.IsBestSellingPackage', 'Y');							
						$this->db->order_by("utg.SortOrder", "desc");				
				
							$query = $this->db->get(); 
							$ii=0;
							foreach($query->result() as $row)
								  {
								$parentitem[$ii]['TourId']= $row->TourId;
								$parentitem[$ii]['TourName'] = $row->TourName;
								$parentitem[$ii]['tour_slug'] = $row->tour_slug;
								$parentitem[$ii]['TourTitle'] = $row->TourTitle;
								$parentitem[$ii]['TourDescription'] = $row->TourDescription;
								$parentitem[$ii]['locationsId'] = $row->locationsId;
								$parentitem[$ii]['homeimage_short'] = $row->homeimage_short;
								
							
								$this->db->select('*');
								$this->db->from('usc_locations'); 
								$this->db->where('ParentID','0');
								$this->db->where('Status', 'Y');
								$this->db->where('locationsId',$row->locationsId);
								$querydesti = $this->db->get(); 
								$sub = 0;
							  
							  foreach($querydesti->result() as $row)
							  {
							  //	$HotelName = str_replace(' ', '-', $row->HotelName);
								//$locationsName = ucwords($locationName);
								$parentitem[$ii]['child'][$sub]['locationsId']= $row->locationsId;
								$parentitem[$ii]['child'][$sub]['locationsName'] = $row->locationsName;								
								$parentitem[$ii]['child'][$sub]['location_url'] = $row->location_url;
							//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = $url.'/'.$locations;
//	$parentitem_tour[$i]['child'][$sub]['AssociatedId'] = 'destination/destination_list/'.$destinationName.'/'.$locations;	
	//$row->AssociatedId;
							//	$parentitem[$ii]['child'][$sub]['location_menudescription'] = $location_menudescription;
								
								$sub++;
							  
							  }
							$ii++;
							  
							  }  
							  
						
			//	echo $this->db->last_query();
			//	die;			
			//	return $query->result_array();
				
				return @$parentitem;
							
			 }	   
		
			public function experiences_home()
		    {
			    
				$this->db->select('*');
				$this->db->from('usc_experiences');
				$this->db->where('Status', 'Y');
				$this->db->order_by('SortOrder', 'asc');
				$query = $this->db->get();
				
				return $query->result_array();
				
				//$this->db->close(); 
				
			}	
		
}
   


?>