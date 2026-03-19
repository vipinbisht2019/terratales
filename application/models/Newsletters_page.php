<?php 
   defined('BASEPATH') OR exit('No direct script access allowed');
   /**
     
   */
class Newsletters_page extends MY_model
{
	
	
	public function newsletter($data){
		
		   if($this->db->insert('usc_newsletter',$data)){
		   	
				return 1;
		   }else{
		   
		   		return 0;
		   }

		
	}
		
}
   


?>