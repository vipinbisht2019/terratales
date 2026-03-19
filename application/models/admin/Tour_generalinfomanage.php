<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Tour_generalinfomanage extends CI_Model
    {
      

	  //-----------------------------------------add------------------------------------------------			 
			function generalinfo_add($data)
			 {
			 
			 //print_r($data); die;
			  // Inserting in Table(usc_tourgeneralinfo) of Database(usc)
			  
				 if($this->db->insert('usc_tourgeneralinfo', $data))
					 {
					   return $this->db->insert_id();
					 }
					else
					 {
					   return 0;
					 } 
			 } 	 
			 
			
			 
		  //-----------------------Add bus and tour associations -------------------------------------------------  
			   
			  public function generalinfo_busestype_assoc($data_1,$TourId,$edit)
			      {
				     if($edit=='yes')
					   {
				     	 $this->db->where('TourId', $TourId);
					     $this->db->delete('usc_tour_buses');
					   }	
					
				     for($i=0;$i<count($data_1);$i++)
					   {
					      if($data_1[$i]!='')
						    {
					          $data_2 = array('TypeId'=>$data_1[$i],'TourId'=>$TourId) ;
					          $this->db->insert('usc_tour_buses', $data_2);
							}   
					   }
							 
				 }	
				 
				 public function tour_departure_date($data,$data11,$data12, $data13, $data2,$TourId,$edit){
				 	

					if($edit=='yes')
					{
					   $this->db->where('tour_id', $TourId);
					  $this->db->delete('usc_tourgeneral_depatureinfo');
					}	
				 
					$data1 = array();
					
					@array_push($data1['departure_dates'] = $data);
					@array_push($data1['departure_dates2'] = $data11);
					@array_push($data1['departure_dates3'] = $data12);
					@array_push($data1['departure_dates4'] = $data13);
					@array_push($data1['month'] = $data2);
					
					//print_r($data1); die;
					
				 	for($i=0;$i<count(@$data1);$i++)
					   {
						error_reporting(0);
						if(($data1['departure_dates'][$i]!='') || ($data1['departure_dates2'][$i]!='') || ($data1['departure_dates3'][$i]!='') || ($data1['departure_dates4'][$i]!='') || ($data1['month'][$i]!=''))
							{

								//print_r($data1['departure_dates'][$i]); 
					          @$data_1 = array('departure_date'=>@$data1['departure_dates'][$i],'departure_date2'=>@$data1['departure_dates2'][$i],'departure_date3'=>@$data1['departure_dates3'][$i],'departure_date4'=>@$data1['departure_dates4'][$i],'month'=>@$data1['month'][$i],'tour_id'=>@$TourId) ;
					      //  print_r($data_1);
					         $this->db->insert('usc_tourgeneral_depatureinfo', @$data_1);
							}  
					   }
					   
					  //die;
				 
				 }
			//-----------------------Add vihicle and tour associations -------------------------------------------------  
			   
			  public function generalinfo_vehicle_assoc($data_1,$TourId,$edit)
			     {
				     if($edit=='yes')
					   {
				     	 $this->db->where('TourId', $TourId);
					     $this->db->delete('usc_tour_toursvehicle');
					   }	
					
				     for($i=0;$i<count($data_1);$i++)
					   {
					      if($data_1[$i]!='')
						    {
					          $data_2 = array('VehicleId'=>$data_1[$i],'TourId'=>$TourId) ;
					          $this->db->insert('usc_tour_toursvehicle', $data_2);
							}  
					   }
				  }	 	
				 
		     //-----------------------Add Agents permission -------------------------------------------------  
			   
			  public function generalinfo_images_add($data_2,$TourId)
			      {
					//   print_r($data_2);
					//   print_r($TourId);
					// die;
	
				     for($i=0;$i<count($data_2);$i++)
					   {
						   //print_r($data_2[$i]); 
					        $data_3 = array('ImageName'=>$data_2[$i]['ImageName'],'TourId'=>$TourId) ;
					        $this->db->insert('usc_tour_images', $data_3);
						//	echo $this->db->last_query();
					   }
					   //die;
					 // $this->db->close();
				 
				 }		  	
				 
				   public function generalinfo_departure_add($data_3,$TourId)
			      {
						//print_r($data_3);
						
				     for($i=0;$i<count($data_3);$i++)
					   {
					        $data_3 = array('departure_date'=>$data_3[$i]['departure_date'],'departure_price'=>$data_3[$i]['departure_price'],'TourId'=>$TourId) ;
					        $this->db->insert('usc_tourgeneral_depatureinfo', $data_3);
					   }
					   
					 // $this->db->close();
				 
				 }	 	 		   	 	 
       //------------------------------------view-----------------------------------------------------		
	       
		    function generalinfo_view($limit,$offset)
			 {
			 	
			//print_r($offset); die;
				
			 	$this->db->select('tgen.TourId,tgen.TourName,tgen.homeimage,tgen.NoofDay,tgen.NoofNight,tgen.NoofNight,tgen.Rating,tgen.SortOrder,tgen.Image,tgen.Status,locations.locationsName,regions.RegionsName,theme.TheamsName');
				$this->db->from('usc_tourgeneralinfo as tgen');
				$this->db->join('usc_regions as regions','tgen.RId = regions.RId','left');
				$this->db->join('usc_theams as theme','tgen.TheamsId = theme.TheamsId','left');
				$this->db->join('usc_tour_location as tl','tgen.TourId = tl.TourId','left');
				$this->db->join('usc_locations as locations','tl.locationsId = locations.locationsId','left');
				$this->db->where('tgen.LeadId',0);
				$this->db->order_by('tgen.TourId',"DESC");
				$this->db->limit($limit, $offset);
				 $query = $this->db->get();
				  	//echo $this->db->last_query(); exit;
				   return $query->result_array();
				$this->db->close();
					
			     
			    	  
	/* $this->db->select("tgen.TourId, tgen.TourName, tgen.NoofDay, tgen.NoofNight, tgen.Rating, tgen.SortOrder, tgen.Image, tgen.Status, resion.RegionsName, locations.locationsName, theams.TheamsName")
			               ->from("usc_tourgeneralinfo as tgen")
						   ->join("usc_regions as resion", "tgen.RId = resion.RId", 'left')
						   ->join(" usc_theams as theams", "tgen.TheamsId = theams.TheamsId", 'left')
						   ->join(" usc_locations as locations", "tgen.locationsId = locations.locationsId", 'left')
						   ->join(" usc_tour_location as userloc", "locations.locationsId = userloc.locationsId", 'left')
						   ->where("tgen.LeadId", 0)
			       	       ->order_by("tgen.SortOrder", "asc");
				   $query = $this->db->get();
				  	echo $this->db->last_query(); exit;
				   return $query->result_array();
                   $this->db->close();*/
				
			 } 
		  //------------------------------------Get toatal record in table for paging-----------------------------------------------------	  
		    function get_tatal()
			 {
			   // Updateing in Table(usc_flash) of Database(usc)
			    
				   $query = $this->db->get('usc_tourgeneralinfo');
				   return $query->num_rows();
                   $this->db->close();
				
			 }  
			 
		  
			 
	      //------------------------------------Delete---------------------------------------------------		
	  	    function generalinfo_delete($id)
			   {
			      // ------------------delete tour general info ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tourgeneralinfo');
 				 // ------------------delete tour images  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tour_images');
				 // ------------------delete tour location  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tour_location');	
				 // ------------------delete tour inclusion  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tour_inclusion');	
				 // ------------------delete tour exclusion  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tour_exclusion');	
				// ------------------delete tour itinerary  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_touritinerary');	
				// ------------------delete tour hotels  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tourhotels');
			    // ------------------delete tour sight  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_toursight');	
				// ------------------delete tour transfer  ----------------------
			        $this->db->where('TourID', $id);
					$this->db->delete('usc_tourtransfer');
				// ------------------delete tour flight  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_toursflight');									
                // ------------------delete tour flight  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tourstrains');	
				// ------------------delete tour bus  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_toursbusesinfoinfo');
				// ------------------delete tour cancellationpolicy  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tourcancellationpolicy');										
                // ------------------delete tour cancellationpolicy  ----------------------
			        $this->db->where('TourId', $id);
					$this->db->delete('usc_tourtermconditions');										

					
					 if($this->db->affected_rows())	
						 { return 1;  } else {  return 0; }  
				 } 

				// check tour is  associated or not with lead to redirect 
	    
	         public function check_lead_tour($TourId)
			     {
			                   $this->db->select('TourId, LeadId, TourName');
							   $this->db->where('TourId', $TourId);
					           $this->db->order_by('TourName', 'asc');
					  $query = $this->db->get('usc_tourgeneralinfo');
					  return  $query->result_array();
					$this->db->close();
			     }   	 
			   
	  //--------------------Delete more (big image)---------------------------------------------------		
	  	    function generalinfo_more_image($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
				  
				    $this->db->select('ImageName');
			        $this->db->where('ImgId', $id);
					$query=$this->db->get('usc_tour_images');
					$this->db->where('ImgId', $id);
					$this->db->delete('usc_tour_images');
					return $query->result_array();
				
						
				 } 	
	  //------------------------------------Delete more (big image)---------------------------------------------------		
	  	    function generalinfo_main_image($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
				  
				    $this->db->select('homeimage');
			        $this->db->where('TourId', $id);
					$query=$this->db->get('usc_tourgeneralinfo');
			
					
					return $query->result_array();
					
						
				 } 
				 
				  function generalinfo_main_image_short($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
				  
				    $this->db->select('homeimage_short');
			        $this->db->where('TourId', $id);
					$query=$this->db->get('usc_tourgeneralinfo');
			
					
					return $query->result_array();
					
						
				 } 
				 
				 function generalinfo_tourheader($id)
				 {
					// Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
					
					  $this->db->select('tourheaderimage');
					  $this->db->where('TourId', $id);
					  $query=$this->db->get('usc_tourgeneralinfo');
			  
					  
					  return $query->result_array();
					  
						  
				   } 
				 
				 function generalinfo_departure_delete($id){
				 	
					$this->db->select('*');
			        $this->db->where('id', $id);
					$query=$this->db->get('usc_tourgeneral_depatureinfo');
					$this->db->where('id', $id);
					$this->db->delete('usc_tourgeneral_depatureinfo');
					return $query->result_array();
					
				 }
				  	 		 
			 
		  //------------------------------------edit view-----------------------------------------------------		
	       
		    function generalinfo_edit($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    			  
						/*$this->db->where('TourId', $id);
						$query = $this->db->get('usc_tourgeneralinfo');
						return $query->result_array();
						$this->db->close();*/
						
						$this->db->where('TourId', $id);
						$query = $this->db->get('usc_tourgeneralinfo')->result_array();
						
						
						foreach($query as $key => $generalInfoValue){
						
							$this->db->where('tour_id', $id);
							$this->db->order_by('id','desc');
							$query[$key]['departureValue'] = $this->db->get('usc_tourgeneral_depatureinfo')->result_array();
							
						}
						
						return $query;
						$this->db->close();
					
						
			  } 	
		   //------------------------------------- Buses Type Edit -----------------------------------------------	
		    function generalinfo_busestype_edit($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		$this->db->select('TypeId');	  
						$this->db->where('TourId', $id);
						$query = $this->db->get('usc_tour_buses');
						$TypeID=$query->result_array();
						 $i=0;
						 $typearray=array();
						 foreach($TypeID as $val)
						   {
						 	  $typearray[$i]=$val['TypeId'];
							  $i++; 
						   }
						   return $typearray;
						$this->db->close();
				  } 
		//--------------------------------------------------------------------------------------------------------------		  
		 	function generalinfo_vehicletype_edit($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
						
						 $this->db->where('TourId', $id);
						 $query = $this->db->get('usc_tour_toursvehicle');
						 $VTypeID=$query->result_array();
						 $i=0;
						 $vtypearray=array();
						 foreach($VTypeID as $val)
						   {
						 	  $vtypearray[$i]=$val['VehicleId'];
							  $i++; 
						   }
						   return $vtypearray;
						$this->db->close();
					
						
			  } 		  
	   //------------------------------------- Bigimage display  --------------------------------------------------------	
		   
		    function generalinfo_bigimages_edit($id)
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    			  
						$this->db->where('TourId', $id);
						$query = $this->db->get('usc_tour_images');
						return $query->result_array();
						$this->db->close();
					
						
			  }  	  	 
	  
	  
				 function generalinfo_departures_edit($id)
				   {
					  // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
								  
							$this->db->where('tour_id', $id);
							$query = $this->db->get('usc_tourgeneral_depatureinfo');
							return $query->result_array();
							$this->db->close();
						
							
				  }  	  	 
		  
	      //------------------------------------edit date-----------------------------------------------------		
	       
		    function generalinfo_edit_data($data,$id)
			  {
			     
			    			  
						$this->db->where('TourId', $id);
						$query = $this->db->update('usc_tourgeneralinfo',$data);
						//$this->db->close();
			  } 
			  
			   function generalinfo_edit_data_short($data,$id)
			  {
			     
			    			  
						$this->db->where('TourId', $id);
						$query = $this->db->update('usc_tourgeneralinfo',$data);
						//$this->db->close();
			  } 

			  function generalinfo_headeredit_data($data,$id){
						$this->db->where('TourId', $id);
						$query = $this->db->update('usc_tourgeneralinfo',$data);

			  }
			 
			  
			  
			  
			  // ----------------------------------------- deleting multiple  recoderd -------------------------------		  
		 function admin_delete_bulk($id)
			 {
			   // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    			  
					$this->db->where_in('TourId', $id);
					$this->db->delete('usc_tourgeneralinfo');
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
			   // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    			  
					$this->db->where_in('TourId', $id1);
					$query = $this->db->update('usc_tourgeneralinfo',$data);
					
					
					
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
			   // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    			  
					$this->db->where_in('TourId', $id1);
					$query = $this->db->update('usc_tourgeneralinfo',$data);
					
					
					
				    if($this->db->affected_rows())	
						  {
							 return 1;
						  }
						else
						 {
							  return 0;
						 }
						
			 } 
			 	
	  //--------------------------------------------------------------- DROP DOWN -----------------------------------------	
	  //-------------------------------------- tour categories drop down -------------------------------------------------------	 	
		 
		  function category_dropdown()
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('TourCategoriesId,TourCategoriesName')	  
						         ->where('Status', 'Y')
						         ->order_by('TourCategoriesName');
						$query = $this->db->get('usc_tourcategories');
						return $query->result_array();
						$this->db->close();
				 } 
		
	  //-------------------------------------- tour theams drop down -------------------------------------------------------	 	
		 
		 function theams_dropdown()
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('TheamsId,TheamsName')	  
						         ->where('Status', 'Y')
						         ->order_by('TheamsName');
						$query = $this->db->get('usc_theams');
						return $query->result_array();
						$this->db->close();
					
						
			  }
			  	  
			  
	//---------------------------------- select bus type ------------------------------------------ 
		  
		   function dropdown_busestype()
			 {
			   // Updateing in Table(usc_buses_type) of Database(usc)
			   			
					 $this->db->from('usc_buses_type as btype')
				            ->join("usc_buses_categories as cat", "btype.CatId = cat.CatId")
							->where('btype.Status','Y')
			    	        ->order_by("btype.TypeId", "desc");
			   	    $query = $this->db->get();
					
                    return $query->result_array();
                    $this->db->close();
				
			 } 	   
			 
		//---------------------------------- select bus type ------------------------------------------ 		 
		  function frequency_dropdown()
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('TourFrequencyId,TourFrequency')	  
						         ->where('Status', 'Y')
						         ->order_by('TourFrequency');
						$query = $this->db->get('usc_tourfrequency');
						return $query->result_array();
						$this->db->close();
				 } 	 
		 //------------------------------------ select vihicle type -----------------------------------		
		 
		      function vehicletype_dropdown()
			   {
			      // Deleteing in Table(usc_tourgeneralinfo) of Database(usc)
			    		
						$this->db->select('VehicleId,VehicleName, MaxPerson')	  
						         ->where('Status', 'Y')
						         ->order_by('SortOrder');
						$query = $this->db->get('usc_toursvehicle');
						return $query->result_array();
						$this->db->close();
				 } 	
	
	
			// Destination List //
			  function destinationList(){
			  	
				$this->db->where('Status','Y');
				$this->db->where('ParentID',0);
			  	$query = $this->db->get('usc_locations')->result_array();
				return $query;
				$this->db->close();
			  
			  }
			 
			 function get_tatal_search($TypeId, $SerachOption, $Keyword)
			 {
			 
			// print_r($SerachOption); die;
			              
					$this->db->select('tgen.TourId,tgen.TourName,tgen.NoofDay,tgen.NoofNight,tgen.NoofNight,tgen.Rating,tgen.SortOrder,tgen.Image,tgen.Status,locations.locationsName,regions.RegionsName,theme.TheamsName');
				$this->db->from('usc_tourgeneralinfo as tgen');
				$this->db->join('usc_regions as regions','tgen.RId = regions.RId','left');
				$this->db->join('usc_theams as theme','tgen.TheamsId = theme.TheamsId','left');
				$this->db->join('usc_tour_location as tl','tgen.TourId = tl.TourId','left');
				$this->db->join('usc_locations as locations','tl.locationsId = locations.locationsId','left');
				if($SerachOption!='' || $Keyword!='')
				{
				   $this->db->like("locations.locationsId", $SerachOption);  
				   $this->db->like("tgen.TourName", $Keyword);
				}	
				
				$this->db->where('tgen.LeadId',0);
				$this->db->order_by('tgen.TourId',"DESC");
				//$this->db->limit($limit, $offset);
				 $query = $this->db->get();
				  	//echo $this->db->last_query(); exit;
				   return $query->result_array();
				$this->db->close();
			} 
			
			 function clients_view_search($limit,$offset, $TypeId, $SerachOption, $Keyword)
			 {
			       	   /*  $this->db->order_by("CustomersId ", "desc");
						  
					 if($SerachOption!='')
					{
					   $this->db->like("locationsId", $SerachOption);  
						
					}				
						 
				$query = $this->db->get('usc_customers',$limit,$offset);
                return $query->result_array();
                $this->db->close();*/
				
				$this->db->select('tgen.TourId,tgen.TourName,tgen.homeimage,tgen.NoofDay,tgen.NoofNight,tgen.NoofNight,tgen.Rating,tgen.SortOrder,tgen.Image,tgen.Status,locations.locationsName,regions.RegionsName,theme.TheamsName');
				$this->db->from('usc_tourgeneralinfo as tgen');
				$this->db->join('usc_regions as regions','tgen.RId = regions.RId','left');
				$this->db->join('usc_theams as theme','tgen.TheamsId = theme.TheamsId','left');
				$this->db->join('usc_tour_location as tl','tgen.TourId = tl.TourId','left');
				$this->db->join('usc_locations as locations','tl.locationsId = locations.locationsId','left');
				if($SerachOption!='' || $Keyword!='')
				{
				   $this->db->like("locations.locationsId", $SerachOption);  
				   $this->db->like("tgen.TourName", $Keyword);
				}	
				
				$this->db->where('tgen.LeadId',0);
				$this->db->order_by('tgen.TourId',"DESC");
				$this->db->limit($limit, $offset);
				 $query = $this->db->get();
				  	//echo $this->db->last_query(); exit;
				   return $query->result_array();
				$this->db->close();
			 } 
			  	    
			   		  				 
			 public function tourTypeList(){

			 	$this->db->select('*');
			 	$this->db->from('usc_tour_types');
			 	//$this->db->order_by('sort_order',desc);
			 	$this->db->where('status','Y');
			 	$q = $this->db->get()->result_array();
			 	return $q; 
			 	$this->db->close();
			 }  			 	
	   		 	 
			 
   }
?>