<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Hotel_page extends MY_model
{

	function detail($hotelId){

		$hotelData = array();

		$this->db->where('Status','Y');
		$this->db->where('HotelId',$hotelId);
		$hotelData['hotelDetails']  = $this->db->get('usc_hoteles')->row_array();

		$this->db->select('uhf.*,uf.Title,uf.Images');
		$this->db->from('usc_hotel_facilities as uhf');
		$this->db->join('usc_facilities as uf','uhf.fId = uf.fId','left');
		$this->db->where('uhf.HotelId',$hotelId);
		$hotelData['hotelFacilities'] = $this->db->get()->result_array();

		$this->db->where('hotel_id',$hotelId);
		$hotelData['hotelSliderImages'] = $this->db->get('usc_hotels_moreimages')->result_array();

		$this->db->select('uhs.*,uh.HotelId,uh.HotelName,uh.SmallImage');
		$this->db->from('usc_hotel_smililar as uhs');
		$this->db->join('usc_hoteles as uh','uhs.hotel_id = uh.HotelId','left');
		$this->db->where('uhs.hotel_id',$hotelId);
		$hotelData['hotelSimilarHotels'] = $this->db->get()->result_array();

		$this->db->select('ug.*,uh.HotelId,uh.HotelName,uh.SmallImage');
		$this->db->from('usc_gallery as ug');
		$this->db->join('usc_hoteles as uh','ug.HotelId = uh.HotelId','left');
		$this->db->where('ug.HotelId',$hotelId);
		$hotelData['hotelHotelsImages'] = $this->db->get()->result_array();

		// $this->db->where('hotel_id',$hotelId);
		// $hotelData['hotelSimilarHotels'] = $this->db->get('usc_hotel_smililar')->result_array();

	
	//	echo "<pre>"; print_r($hotelData); die;

		return $hotelData; 
		$this->db->close();

	}	

	function getHotelId($hotelName){

		$HotelName = str_replace('-', ' ', $hotelName);

		$this->db->where('HotelName',$HotelName);
		$q = $this->db->get('usc_hoteles')->row_array();
		return $q['HotelId'];
		$this->db->close();

		
		
	}
	
		public function slider_data()
	{
		$this->db->select('*');
		$this->db->from('usc_flashhotel');			
		$this->db->where('Status','Y');
		$this->db->order_by('SortOrder','asc');
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	
	
	public function resorts_lodges()
	{
		$this->db->select('*');
		$this->db->from('usc_hoteles');		
		$this->db->where('hoteltypeId',20);
		$this->db->where('Status','Y');
		$this->db->order_by('HotelId','desc');
		$q = $this->db->get()->result_array();		
		//echo $this->db->last_query();
		//die;
		return $q;
		
	}
	
	public function luxury_home_stays()
	{
		$this->db->select('*');
		$this->db->from('usc_hoteles');
		$this->db->where('hoteltypeId',21);
		$this->db->where('Status','Y');		
		$this->db->order_by('HotelId','desc');
		$q = $this->db->get()->result_array();		
		//echo $this->db->last_query();
		//die;
		return $q;
		
	}
	
	
	public function about_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id',1);		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	public function services_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id',2);		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	public function ourteam_data()
	{
		$this->db->select('*');
		$this->db->from('usc_staff');
		$this->db->where('status','y');	
		$this->db->order_by('SortOrder','asc');		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	public function media_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id',6);		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	public function blog_list_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id');		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}

	public function blog_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id',7);		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	
	public function contactus_data()
	{
		$this->db->select('*');
		$this->db->from('usc_static_pages');
		$this->db->where('page_id',8);		
		$query = $this->db->get()->result_array();		
	//	echo $this->db->last_query();
	//	die;
		return $query;
		
	}
	
	
	
	
	



		
}
   


?>