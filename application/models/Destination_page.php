<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
  
class Destination_page extends MY_model
  {
	
		public function get_destinations()
		{	
					
			$this->db->select('*');
			$this->db->where('ParentID','0');
			$this->db->where('Status', 'Y');
			$locationwisetour = $this->db->get('usc_locations')->result_array();

		
			foreach ($locationwisetour as $key => $locwiseValue) {
					
			$this->db->select('*');
			$this->db->where('ParentID','0');
			$this->db->where('Status', 'Y');
			$locationList = $this->db->get('usc_locations')->result_array();
			
			foreach ($locationList as $key => $locValue) {
				
				$this->db->select('utg.*,ul.*');
				$this->db->from('usc_tourgeneralinfo as utg');
				$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
				$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
				$this->db->where('tl.locationsId',$locValue['locationsId']);
				$this->db->where('utg.Status','Y');						
				
				$locationList[$key]['loctourList'] = $this->db->get()->result_array();
		
				}
			
			}		
		
			// 	 echo '<pre>'; print_r($locationList); 
			//   die;
			return $locationList;
		
			$this->db->close();
		}
	
		
		public function destinationsublist($tourname33){
			
			//print_r($_POST);
			$subLoclist ='';
			$this->db->select('*');
			$this->db->where('locationsName', $tourname33);
			$this->db->where('Status', 'Y');
			$locSubList = $this->db->get('usc_locations')->result_array();

				foreach ($locSubList as $key => $locValue) {
				
				$this->db->select('utg.*,ul.*');
				$this->db->from('usc_tourgeneralinfo as utg');
				$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
				$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
				$this->db->where('tl.locationsId',$locValue['locationsId']);
				$this->db->where('utg.Status','Y');				
				
				$locSubList[$key]['loctourList'] = $this->db->get()->result_array();
		
				}			
                   
			return $locSubList;
			$this->db->close();
		}
		
		
			
		public function destinationsublist_tour($tourname33,$locationsMovement)
		{
			
		//	echo $tourname33;
			// echo "<br>";
		//	echo $locationsMovement;
			
		//	die();
			//print_r($_POST);
			$subLoclist ='';
			$this->db->select('*');
			$this->db->where('locationsName', $tourname33);
			$this->db->where('Status', 'Y');
			$locSubList = $this->db->get('usc_locations')->result_array();

				foreach ($locSubList as $key => $locValue) {
				
				$this->db->select('utg.*,ul.*');
				$this->db->from('usc_tourgeneralinfo as utg');
				$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
				$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
				$this->db->where('tl.locationsId',$locValue['locationsId']);
				$this->db->where('utg.movement',$locationsMovement);
				$this->db->where('utg.Status','Y');				
				
				$locSubList[$key]['loctourList'] = $this->db->get()->result_array();
		
				}			
                   
			return $locSubList;
			$this->db->close();
		}
		
	
/*	
		public function destinationsData()
		{
			
			
			$query = $this->db->get('usc_tourgeneralinfo');
			 $allTourList = $query->result_array();
			 
			 $indiaList = array();
			 $asiaList = array();
			 $europeList = array();
			
			foreach($allTourList as $key => $value){
			 
				$this->db->where('locationsId', '1');
			 	$india = $this->db->get('usc_tourgeneralinfo');
				$indiaList = $india->result_array();
			 	
				$this->db->where('locationsId', '2');
			 	$asia = $this->db->get('usc_tourgeneralinfo');
				$asiaList = $asia->result_array();
				
				$this->db->where('locationsId', '3');
			 	$europe = $this->db->get('usc_tourgeneralinfo');
				$europeList = $europe->result_array();
			 }
			
			 $q12 = array('indialist' => $indiaList,'asiaList' => $asiaList, 'europeList' => $europeList);
			 
			 return $q12;
			 
			$this->db->close();  
		}
		
		*/
		
		/*
		
		
		public function india(){
		
				$this->db->where('page_id', '9');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  	
		
		}
		
		public function asia(){
			
				$this->db->where('page_id', '10');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
			
		}
		
		public function europe(){
		
			
			
			$this->db->where('page_id', '11');
	   		    $query = $this->db->get('usc_static_pages');
				return $query->result_array();
				$this->db->close();  
		
		
		}
		*/
		
		public function getTourId($tourid_slug){
		
	//	print_r($tourid_slug); die;
		
			$this->db->select('*');
			$this->db->from('usc_tourgeneralinfo');
			$this->db->where('tour_slug',$tourid_slug);
			$tourId = $this->db->get()->row_array();
			//print_r($tourId); die;
			return $tourId['TourId']; 
				$this->db->close();
		}
		
		public function destiDetails($tourid_slug){
		
		//	echo $tourid_slug; die;
	
			//$touridSlug = str_replace('-',' ',$tourid_slug);
			
			//echo $touridSlug.'<br>';  die;
			
			

			$this->db->select('TourId');
			$this->db->from('usc_tourgeneralinfo');
			$this->db->where('tour_slug',$tourid_slug);
			$tourId = $this->db->get()->result_array();
			//echo $this->db->last_query(); die;
			
			foreach ($tourId as $key => $tidValue) {

				$this->db->select('*');
				$this->db->from('usc_tourgeneralinfo');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourGenInfo = $this->db->get()->row_array();
				
				$this->db->select('uti.ExclusionID ,ui.TourInclusionsName');
				$this->db->from('usc_tour_exclusion as uti');
				$this->db->join('usc_tourinclusions as ui','uti.ExclusionID = ui.TourInclusionsId','left');
				$this->db->where('uti.TourId',$tidValue['TourId']);
				$tourExclusionInfo = $this->db->get()->result_array();
				
				$this->db->select('uti.InclusionID ,ui.TourInclusionsName');
				$this->db->from('usc_tour_inclusion as uti');
				$this->db->join('usc_tourinclusions as ui','uti.InclusionID = ui.TourInclusionsId','left');
				$this->db->where('uti.TourId',$tidValue['TourId']);
				$tourInclusionInfo = $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourIternityInfo = $this->db->get()->result_array();
				
				$this->db->select('count(ItenaryDay) as days');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$totDays = $this->db->get()->row_array();
				
				$this->db->select('*');
				$this->db->from('usc_tourhotels');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourHotelInfo = $this->db->get()->result_array();
				
				
				$this->db->select('*');
				$this->db->from('usc_tour_images');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourImages = $this->db->get()->result_array();
			
				$this->db->select('im.*');
				$this->db->from('usc_tour_info_detail as tid');
				$this->db->join('usc_info_manager as im','im.id= tid.info_detail_id');
				$this->db->where('tid.tour_id',$tidValue['TourId']);
				$this->db->where('im.info_category','usefull_information');
				$tourUsefullInfo = $this->db->get()->result_array();
					
				$this->db->select('im.*');
				$this->db->from('usc_tour_info_detail as tid');
				$this->db->join('usc_info_manager as im','im.id= tid.info_detail_id');
				$this->db->where('tid.tour_id',$tidValue['TourId']);
				$this->db->where('im.info_category','important_information');
				$tourImportantInfo = $this->db->get()->result_array();
			
				
				/*$this->db->select('*');
				$this->db->from('usc_tour_info_detail');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('info_type','important_information');
				$tourImpInfo = $this->db->get()->result_array();*/
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				// $this->db->where('quotes_type','quotes');
				$tourQuotes= $this->db->get()->result_array();
				
				
				$this->db->select('*');
				$this->db->from('usc_gallary_morephoto');
				$this->db->where('gallery_id',$tidValue['TourId']);
				// $this->db->where('quotes_type','quotes');
				$tourgallary_morephoto= $this->db->get()->result_array();

				$this->db->select('*');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourMeal= $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('quotes_type','supplements');
				$tourSupplements= $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('quotes_type','flight_subcharges');
				$tourFlightSubcharges= $this->db->get()->result_array();
				
				$this->db->select('DISTINCT(month), departure_date,departure_date2,departure_date3,departure_date4');
				$this->db->from('usc_tourgeneral_depatureinfo');
				$this->db->where('tour_id',$tidValue['TourId']);
				$tourDepartureInfo= $this->db->get()->result_array();

				$this->db->select('td.*');
				$this->db->from('usc_tourgeneral_depatureinfo as td');
				$this->db->where('td.tour_id',$tidValue['TourId']);
				$this->db->limit(1);
				$tourDepartList = $this->db->get()->result_array();

				$this->db->select('*');
				$this->db->from('usc_tourgeneral_depatureinfo');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->limit(1);
				$tourGroupDates= $this->db->get()->result_array();
				
				date_default_timezone_set('Asia/Kolkata');
				$date = date("Y-m-d");
				
				 $month =  date('M',strtotime('first day of +1 month'));
				  $month_number = date("n",strtotime($month));
				/* $month1 =  date('M',strtotime('first day of -1 month'));*/
				// echo $month_number; die;
				foreach($tourGroupDates as $key => $dateValue){
				
					//print_r($dateValue);
					
					$date1 = '';
					$date2 = '';
					$date3 = '';
					$date4 = '';
					
					$month_number2 =   date("n",strtotime($dateValue['month']));
					 
					if(($month_number <= $month_number2)){
						
					 	$date1 =  $dateValue['departure_date'];
						
					}else{
						 $date1 = '';
					}
					
					if(($month_number <= $month_number2)){
						
						 
						 $date2 = $dateValue['departure_date2'];
					
					}else{
						 
						$date2 = '';
					}
					
					if(($month_number <= $month_number2)){
					
						  $date3 = $dateValue['departure_date3'];
					
					}else{
						
						 $date3 ='';
					}
					
					if(($month_number <= $month_number2)){
					
						 $date4 = $dateValue['departure_date4'];
					
					}else{
						
						 
						 $date4 ='';
					
					}
					
					$dataValue = array('departure_date' => $date1, 'departure_date2' => $date2, 'departure_date3' => $date3, 'departure_date4' => $date4);
				
					//echo '<pre>'; print_r($tourGroupDates);
					//echo count($dataValue); die;
					$tourGroupDates[$key]['datesValue'] = $dataValue;
					
				}
				
			}
				//echo count($tourGroupDates[$key]['datesValue']); die;
		//	die;
			error_reporting(0);
			$result = array('tourMeal'=> @$tourMeal,'tourGenInfo' => $tourGenInfo, 'tourExclusionInfo' => $tourExclusionInfo,'tourInclusionInfo' => $tourInclusionInfo,'tourIternityInfo'=> $tourIternityInfo,'tourHotelInfo' => $tourHotelInfo,'tourImages' => $tourImages,'tourUsefullInfo' => $tourUsefullInfo,'tourImportantInfo' => $tourImportantInfo,'tourFlightSubcharges'=> $tourFlightSubcharges ,'tourSupplements' => $tourSupplements , 'tourQuotes' => $tourQuotes, 'tourgallary_morephoto' => $tourgallary_morephoto, 'tourDepartureInfo' => $tourDepartureInfo,'totalDays' => $totDays,'tourGroupDates' => $tourGroupDates,'tourDepartList' => $tourDepartList);
					//	echo '<pre>'; print_r($tourGroupDates); die;
			return $result;
			
			$this->db->close();
			
			
		
		}
		
		
		public function tour_info_add($data){
		
		//print_r($data); die;
		
		if($this->db->insert('usc_tour_info_request', $data))
			 {
			   return $this->db->insert_id();
			 }
			else
			 {
			   return 0;
			 } 
		
		
		}

		public function destinationTourList($locationsId){

			$locations = str_replace('-', ' ', $locationsId);
			
			$locationName = ucwords($locations);
			
			
			$this->db->where('locationsName', $locationName);
			$query1 = $this->db->get('usc_locations');
			$locationsName = $query1->row_array();

			$this->db->where('ParentID', $locationsName['locationsId']);
			$query1 = $this->db->get('usc_locations');
			$locationsNameList = $query1->result_array();	
			
			foreach ($locationsNameList as $key => $locValue) {
				
				$this->db->select('utg.*,ul.*');
				$this->db->from('usc_tourgeneralinfo as utg');
				$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
				$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
				//$this->db->join('usc_locations as ull','tl.locationsId  = ull.ParentID','left');
				$this->db->where('tl.locationsId',$locValue['locationsId']);
				//$this->db->where('ul.ParentID',$locationsName['locationsId']);
				$tourlist = $this->db->get()->result_array();

				foreach($tourlist as $key => $tourValue){
				
					$this->db->select('td.*');
					$this->db->from('usc_tourgeneral_depatureinfo as td');
					$this->db->where('td.tour_id',$tourValue['TourId']);
					$tourlist[$key]['tourDepartList'] = $this->db->get()->result_array();

				}
				$tourData[] = $tourlist;
			}

			// echo '<pre>'; print_r($tourData); 
			//  die;
			$result = array('locationsName' => $locationsName , 'tourlist' => $tourData);
			// 	 echo '<pre>'; print_r($result); 
			//    die;
			return $result;
			$this->db->close(); 

		}
		
		
		public function tour_tablist(){
			
			
			$this->db->select('id,tour_types');			
			$this->db->from('usc_tour_types');			
		//	$this->db->from('usc_tourgeneralinfo');		
			$qq = $this->db->get();
			$tourtabs = $qq->result_array();
		//	echo $this->db->last_query();
		//	die();
			
			return $tourtabs;
		}
		
		public function tour_tablistInfo(){
			
			
			$this->db->select('utg.*,utt.*');						
		//	$this->db->from('usc_tourgeneralinfo');	
			$this->db->from('usc_tourgeneralinfo as utg');
			$this->db->join('usc_tour_types as utt','utt.id = utg.tours_type','inner');			
			$qq = $this->db->get();
			$tourtabs = $qq->result_array();
			
			foreach($tourtabs as $key => $tourValue){
				//	echo '<pre>'; print_r($tourValue);
					$this->db->select('td.*');
					$this->db->from('usc_tourgeneral_depatureinfo as td');
					$this->db->where('td.tour_id',$tourValue['TourId']);
					$this->db->limit(1);
					$tourtabs[$key]['tourDepartList']  = $this->db->get()->result_array();
						
				}
		//	echo $this->db->last_query();
		//	die();
			
			return $tourtabs;
		}
		
		
		
		public function india_list($locationsId){

			$locations = str_replace('-', ' ', $locationsId);
			
			$locationName = ucwords($locations);
			
			
			$this->db->where('locationsName', $locationName);
			$query1 = $this->db->get('usc_locations');
			$locationsName = $query1->row_array();	
			
			// $this->db->where('ParentID', $locationsName['locationsId']);
			// $query1 = $this->db->get('usc_locations');
			// $locationsNameList = $query1->result_array();				
				
			// 	$this->db->select('utg.*,ul.*');
			// 	$this->db->from('usc_tourgeneralinfo as utg');
			// 	$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
			// 	$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
			// 	$this->db->where('tl.locationsId',$locationsName['locationsId']);
			// 	$tourlist = $this->db->get()->result_array();
				
			// 	foreach($tourlist as $key => $tourValue){
				
			// 		$this->db->select('td.*');
			// 		$this->db->from('usc_tourgeneral_depatureinfo as td');
			// 		$this->db->where('td.tour_id',$tourValue['TourId']);
			// 		$this->db->limit(1);
			// 		$tourlist[$key]['tourDepartList'] = $this->db->get()->result_array();
				
			// 	}
				
			// 	$result = array('locationsName' => $locationsName , 'tourlist' => $tourlist);
			// return $result;
			// $this->db->close();
			
			// "<pre>"; print_r($locationsName['locationsId']); die;
			
			// $this->db->select('locationsId,locationsName');
			// $this->db->from('usc_locations');
			// if($locationsName['locationsId'] == '1'){

			// 	$this->db->where('ParentID',$locationsName['locationsId']);

			// }else{

			// 	$this->db->where('locationsId',$locationsName['locationsId']);
			// }
			// $locationList = $this->db->get()->result_array();

			
			// foreach ($locationList as $key => $locValue) {

				$this->db->select('tgen.*,uloc.*');
				$this->db->from('usc_tour_location as loc');
				$this->db->join('usc_tourgeneralinfo as tgen','tgen.TourId = loc.TourId','left');
				$this->db->join('usc_locations as uloc','loc.locationsId = uloc.locationsId','left');	
				if($locationsName['locationsId'] != '1'){

					$this->db->where('loc.locationsId',$locationsName['locationsId']);

				}else{

					$this->db->where('uloc.ParentID',$locationsName['locationsId']);

				}
				$this->db->order_by('tgen.SortOrder');
				$tourList = $this->db->get()->result_array();
				
				foreach($tourList as $key => $tourValue){
				//	echo '<pre>'; print_r($tourValue);
					$this->db->select('td.*');
					$this->db->from('usc_tourgeneral_depatureinfo as td');
					$this->db->where('td.tour_id',$tourValue['TourId']);
					$this->db->limit(1);
					$tourList[$key]['tourDepartList']  = $this->db->get()->result_array();
						
				}
				// $tourList[$key]['tourDepartList'] = $tourDepartList;
				// echo '<pre>'; print_r($tourDepartList);
		//	}
			
		//	die;
		//	echo count($tourList); die;
		//echo '<pre>'; print_r($tourList); die;
			$result = array('locationsName' => $locationsName , 'tourlist' => $tourList);
			//echo '<pre>'; print_r($result); die;
			return $result;
			$this->db->close();
			
		
		}
		
		
		public function destination_list($locationsId){
		
				$locations = str_replace('-', ' ', $locationsId);
				$locationName = ucwords($locations);
				//echo $locationName; 
				$this->db->where('locationsName', $locationName);
				$query1 = $this->db->get('usc_locations');
				$locationsName = $query1->result_array();	
			
				$this->db->where('ParentID', $locationsName[0]['locationsId']);
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_locations'); 
				
				//echo $this->db->last_query(); die;
				return $query->result_array();
				$this->db->close();
			
		}
		
			public function theme_list(){
			
			
				//$this->db->where('SortOrder', 'DESC');
				$this->db->where('Status', 'Y');
	   		    $query = $this->db->get('usc_theams'); 
				return $query->result_array();
				$this->db->close();
			
		}
		
		public function tour_filter($locationsId,$themeName,$min,$max,$minduration,$maxduration){
		
			error_reporting(0);
			
			$locations = str_replace('-', ' ', $locationsId);
			
			$locationName = ucwords($locations);
			
			$this->db->where('locationsName', $locationName);
			$query1 = $this->db->get('usc_locations');
			$locationsName = $query1->row_array();	
			
			
			
			$this->db->where('TheamsName', $themeName);
			$query2 = $this->db->get('usc_theams');
			$themeData = $query2->result_array();
			
				//print_r($themeData[0]['TheamsId']); die;
			
			$this->db->select('utg.*,ul.*');
			$this->db->from('usc_tourgeneralinfo as utg');
			$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');				
			$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
			
		
			if(!empty($locationName)){
			
				$this->db->where('tl.locationsId',$locationsName['locationsId']);
				
			}
			if(!empty($themeName)){
			
				$this->db->or_where('utg.TheamsId',$themeData[0]['TheamsId']);
				
			}
			if($locationName != '' || $themeName != ''){
			
				$this->db->or_where('tl.locationsId',$locationsName['locationsId']);
				$this->db->or_where('utg.TheamsId',$themeData[0]['TheamsId']);

			}
			if($min!='' && $max!=''){

				$this->db->or_where("utg.departure_price BETWEEN '".$min."' AND '".$max."'");
				

			}
			if($minduration!='' && $maxduration!=''){

				$this->db->or_where("utg.NoofDay BETWEEN '".$minduration."' AND '".$maxduration."'");
				

			}
			
			
			
		//	$query = $this->db->get()->result_array();
//echo $this->db->last_query(); die;
			//return $query;
			
			$tourlist = $this->db->get()->result_array();
			
			foreach($tourlist as $key => $tourValue){
			
				$this->db->select('td.*');
				$this->db->from('usc_tourgeneral_depatureinfo as td');
				$this->db->where('td.tour_id',$tourValue['TourId']);
				$tourlist[$key]['tourDepartList'] = $this->db->get()->result_array();
		
			}
			
			$result = array('locationsName' => $locationsName , 'tourlist' => $tourlist);
			return $result;
			
			$this->db->close();  
			
		
		}
		
		public function search_filter($locationsId,$themeId,$duration){
		

				
			$this->db->select('utg.*,ul.*');
			$this->db->from('usc_tourgeneralinfo as utg');
			$this->db->join('usc_tour_location as tl','utg.TourId = tl.TourId','left');
			$this->db->join('usc_locations as ul','tl.locationsId = ul.locationsId','left');
			
			$this->db->where('tl.locationsId',$locationsId);
			$this->db->or_where('utg.TheamsId',$themeId);
			$this->db->or_where('utg.NoofDay',$duration);
			
			$query = $this->db->get()->result_array();
			
			return $query;
			
			$this->db->close();  
			
		
		}

		function pdfDestiDetails($tourName){
			
			//print_r($tourName); die;
			//$tourname = str_replace('-',' ',$tourName);

			$this->db->select('TourId');
			$this->db->from('usc_tourgeneralinfo');
			$this->db->where('TourId',$tourName);
			$tourId = $this->db->get()->result_array();
			
			foreach ($tourId as $key => $tidValue) {

				$this->db->select('*');
				$this->db->from('usc_tourgeneralinfo');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourGenInfo = $this->db->get()->row_array();
				
				$this->db->select('uti.ExclusionID ,ui.TourInclusionsName');
				$this->db->from('usc_tour_exclusion as uti');
				$this->db->join('usc_tourinclusions as ui','uti.ExclusionID = ui.TourInclusionsId','left');
				$this->db->where('uti.TourId',$tidValue['TourId']);
				$tourExclusionInfo = $this->db->get()->result_array();
				
				$this->db->select('uti.InclusionID ,ui.TourInclusionsName');
				$this->db->from('usc_tour_inclusion as uti');
				$this->db->join('usc_tourinclusions as ui','uti.InclusionID = ui.TourInclusionsId','left');
				$this->db->where('uti.TourId',$tidValue['TourId']);
				$tourInclusionInfo = $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourIternityInfo = $this->db->get()->result_array();
				
				$this->db->select('count(ItenaryDay) as days');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$totDays = $this->db->get()->row_array();
				
				$this->db->select('*');
				$this->db->from('usc_tourhotels');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourHotelInfo = $this->db->get()->result_array();
				
				
				$this->db->select('*');
				$this->db->from('usc_tour_images');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourImages = $this->db->get()->result_array();
			
				$this->db->select('*');
				$this->db->from('usc_tour_info_detail');
				$this->db->where('tour_id',$tidValue['TourId']);
				$tourUsefullInfo = $this->db->get()->result_array();
					
				foreach ($tourUsefullInfo as $key => $tourvalue) {
					# code...
					$this->db->select('*');
					$this->db->from('usc_info_manager');
					$this->db->where('id',$tourvalue['info_detail_id']);
					$tourUsefullInfo1[]= $this->db->get()->result_array();
					
				}
			
				
				$this->db->select('*');
				$this->db->from('usc_tour_info_detail');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('info_type','important_information');
				$tourImpInfo = $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				// $this->db->where('quotes_type','quotes');
				$tourQuotes= $this->db->get()->result_array();

				$this->db->select('*');
				$this->db->from('usc_touritinerary');
				$this->db->where('TourId',$tidValue['TourId']);
				$tourMeal= $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('quotes_type','supplements');
				$tourSupplements= $this->db->get()->result_array();
				
				$this->db->select('*');
				$this->db->from('usc_tour_quotes_details');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->where('quotes_type','flight_subcharges');
				$tourFlightSubcharges= $this->db->get()->result_array();
				
				$this->db->select('DISTINCT(month), departure_date,departure_date2,departure_date3,departure_date4');
				$this->db->from('usc_tourgeneral_depatureinfo');
				$this->db->where('tour_id',$tidValue['TourId']);
				$tourDepartureInfo= $this->db->get()->result_array();

				$this->db->select('*');
				$this->db->from('usc_tourgeneral_depatureinfo');
				$this->db->where('tour_id',$tidValue['TourId']);
				$this->db->limit(1);
				$tourGroupDates= $this->db->get()->result_array();
				
				date_default_timezone_set('Asia/Kolkata');
				$date = date("Y-m-d");
				
				 $month =  date('M',strtotime('first day of +1 month'));
				 $month_number = date("n",strtotime($month));
				/* $month1 =  date('M',strtotime('first day of -1 month'));*/
				// echo $month_number; die;
				foreach($tourGroupDates as $key => $dateValue){
				
					
					
					$date1 = '';
					$date2 = '';
					$date3 = '';
					$date4 = '';
					
					 $month_number2 =   date("n",strtotime($dateValue['month']));
					 
					if(($month_number <= $month_number2)){
						
						$date1 =  $dateValue['departure_date'];
						
					}else{
						 $date1 = '';
					}
					
					if(($month_number <= $month_number2)){
						
						 
						 $date2 = $dateValue['departure_date2'];
					
					}else{
						 
						$date2 = '';
					}
					
					if(($month_number <= $month_number2)){
					
						  $date3 = $dateValue['departure_date3'];
					
					}else{
						
						 $date3 ='';
					}
					
					if(($month_number <= $month_number2)){
					
						 $date4 = $dateValue['departure_date4'];
					
					}else{
						
						 
						 $date4 ='';
					
					}
					
					$dataValue = array('departure_date' => $date1, 'departure_date2' => $date2, 'departure_date3' => $date3, 'departure_date4' => $date4);
				
					//echo '<pre>'; print_r($tourGroupDates);
				
					$tourGroupDates[$key]['datesValue'] = $dataValue;
					
				}

			}
			
				
			
			$result = array('tourMeal'=>$tourMeal,'tourGenInfo' => $tourGenInfo, 'tourExclusionInfo' => $tourExclusionInfo,'tourInclusionInfo' => $tourInclusionInfo,'tourIternityInfo'=> $tourIternityInfo,'tourHotelInfo' => $tourHotelInfo,'tourImages' => $tourImages,'tourUsefullInfo' => @$tourUsefullInfo,'tourUsefullInfo1'=>@$tourUsefullInfo1,'tourImpInfo'=>$tourImpInfo,'tourFlightSubcharges'=> $tourFlightSubcharges ,'tourSupplements' => $tourSupplements , 'tourQuotes' => $tourQuotes,'tourDepartureInfo' => $tourDepartureInfo,'totalDays' => $totDays,'tourGroupDates' => $tourGroupDates);
			
			//echo '<pre>'; print_r($result); die;
					
			return $result;
		
		}
	 
		
			
		
}
   


?>