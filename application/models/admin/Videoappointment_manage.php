<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Videoappointment_manage extends CI_Model
    {
 		function video_list(){
			
			$this->db->select('*');
			$this->db->from('usc_bookappointment');
			$q = $this->db->get()->result_array();
			//print_r($q); die;
			return $q; 
			$this->db->close();
		
		}
			 
   }
?>