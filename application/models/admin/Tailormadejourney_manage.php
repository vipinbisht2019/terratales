<?php 
defined('BASEPATH') OR exit('No direct script access allowed');
   /**
 
   */
 class Tailormadejourney_manage extends CI_Model
    {
 		function tailormade_list(){
			
			$this->db->select('*');
			$this->db->from('tailormadejourney');
			
			$q = $this->db->get()->result_array();
			//print_r($q); die;
			return $q; 
			$this->db->close();
		
		}
			 
   }
?>