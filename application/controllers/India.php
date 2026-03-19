<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class India extends User_controller 
{

   public function index()
	  {
	      	
			  $data=$this->comman_data();
	     // ---------------------------------- load destination model --------------------		
		 
			   $locationsnames= $this->uri->segment(1);
			  
		      $this->load->model('India_page') ;		  
			//  die;
			$data['countryName']=$locationsnames;
		
			 $data['destinationList']=$this->India_page->get_destinations();
			  $this->load->view('tour',$data);
	  }  

	  public function Inbound() {

	 	  		$data=$this->comman_data();				     		
		      	$this->load->model('India_page') ;
				
				$locationsnames= $this->uri->segment(1);
	     		$locationsId = $this->uri->segment(2);
				
			//	$locationsId = "Inbound";
				$tourname22 = strtolower($locationsId);

				$tourname33 = str_replace("-"," ",$tourname22);			
				
				$data['countryName']=$locationsnames;
				$data['tourname'] = $tourname33;	
				 
			 	$data['destinationsublist']=$this->India_page->destinationsublist($tourname33);	
				
				 	$this->load->view('tour_list',$data);
			 // 	$this->load->view('destinationlist',$data);
				
			  
			} 	

		public function Domestic() {

			$data=$this->comman_data();			     		
			$this->load->model('India_page') ;
			
			$locationsnames = $this->uri->segment(1);			
			$locationsId = $this->uri->segment(2);
			
		//	$locationsId = "Inbound";
			$tourname22 = strtolower($locationsId);

			$tourname33 = str_replace("-"," ",$tourname22);			
			
			$data['countryName']=$locationsnames;
			$data['tourname'] = $tourname33;	
			 
			$data['destinationsublist']=$this->India_page->destinationsublist($tourname33);	
			
				$this->load->view('tour_list',$data);
		 // 	$this->load->view('destinationlist',$data);
			
		  
		} 		
	
	  public function detail(){

	 	  		$data=$this->comman_data();
		      	$this->load->model('India_page');	
				
				$locationsnames = $this->uri->segment(1);
		//	echo "<br>";
				$locationsId = $this->uri->segment(3);
		//	echo "<br>";
				$tourid_slug = $this->uri->segment(4);
				
			//	echo $tourid_slug;
			//	 die;
				$data['tourid_slug'] =$tourid_slug;
						 
			
				$data['tourid'] = $this->India_page->getTourId($tourid_slug);
				$tourId = $data['tourid'];
				$data['destiDetails']=$this->India_page->destiDetails($tourid_slug);
			
			  //	$this->load->view('destination_details',$data);
				 	$this->load->view('tour_details',$data);
			  
			  
	 }
	 
	 
	 
	  public function tour() {

	 	  		$data=$this->comman_data();
	     		 $locationsId = $this->uri->segment(3);	

			//	die();
				$tourname22 = strtolower($locationsId);

				$tourname33 = str_replace("-"," ",$tourname22);			
				
				$data['tourname'] = $tourname33;	
				
			//	echo "<br>";				
	     		 $locationsMovement = $this->uri->segment(4);


				
		      	$this->load->model('India_page') ;
				 
			 	$data['destinationsublist_tour']=$this->India_page->destinationsublist_tour($tourname33,$locationsMovement);	
				
			  	$this->load->view('destinationlist_tour',$data);
			  
			 } 
	 

/*	  public function details(){

	 	  		$data=$this->comman_data();
	     		$tourid = $this->uri->segment(5);
				//echo $tourid; die;
				//$data['TourId'] =$tourid;
				
		      	 $this->load->model('Destination_page');
				 
			
				$data['TourId'] = $this->Destination_page->getTourId($tourid);
			  	$data['destination_detail']=$this->Destination_page->destination_detail();
				$data['destiDetails']=$this->Destination_page->destiDetails($tourid);
				// $data['info_detail']=$this->Destination_page->info_manage_delay($tourid);
			
			  	$this->load->view('tour_detail',$data);
			  
			  
	 }
*/

/*
	 
	 public function tour_info_add(){
		
		//print_r($_POST); die;
	 	
			$data=$this->comman_data();
		    $this->load->model('Destination_page') ;
			 
			 
	 
	  		$data1 = array(	
                  			'participants' => $this->input->post('participants'),
                  			'first_name' => $this->input->post('first_name'),
                  			'surname' => $this->input->post('surname'),
				   			'date' => $this->input->post('date'),
				    		'email' => $this->input->post('email'),
                 			'phone_no' => $this->input->post('phone'),
				   			'tour_id' => $this->input->post('tour_id'),
				    		'message' => $this->input->post('message'));
						
						
    		$tourInfoId = $this->Destination_page->tour_info_add($data1);
	 		if($tourInfoId>0)
			{
				
				$this->session->set_flashdata('TourInfo', 'Records added successfully');
				redirect(base_url('destination'));
			
			}else{
					$this->session->set_flashdata('TourInfo', 'Records added successfully');
				redirect(base_url('destination'));
				redirect(base_url('destination/detail'));
			}
	 
	 
	 }
	 */
	 
	 
	 
	 /*
	 public function tourFilter(){
	 
	 	$data=$this->comman_data();
		$destination=$this->input->post('destination');
		$themeName=$this->input->post('themeName');
		$min=$this->input->post('min');
		$max=$this->input->post('max');
		$minduration=$this->input->post('minduration');
		$maxduration=$this->input->post('maxduration');
		
		$subDestination = str_replace(' ','-',$destination);
		
		$this->load->model('Destination_page');
		
				$data['tour_tab']=$this->Destination_page->tour_tablist();
				$data['tour_tabinfo']=$this->Destination_page->tour_tablistInfo();
		
		$data['india_list']=$this->Destination_page->tour_filter($destination,$themeName,$min,$max,$minduration,$maxduration); 
		$data['locationsId'] = $subDestination;
		$this->load->view('tour_filter',$data);
		 
	 
	 }
	 */
	 
	/*  public function search(){
	 
	 
	 	$data=$this->comman_data();
		$destination=$this->input->post('destination');
		$themeName=$this->input->post('theme');
		$duration=$this->input->post('duration');

		
		$this->load->model('Destination_page'); 
		
		$data['india_list']=$this->Destination_page->search_filter($destination,$themeName,$duration); 
		
		
		 
		$this->load->view('search_view',$data);
		 
	 
	 }
	 
	   function convertsssspdf(){

		$data=$this->comman_data();
		$tourid = $this->uri->segment(3);
		$this->load->model('Destination_page'); 
		$data['destiDetails']=$this->Destination_page->pdfDestiDetails($tourid);
		$this->load->view('pdf',$data);

		
 
	// Get output html
      //	$html = $this->output->get_output();
        
        // // Load pdf library	
         //$this->load->library('pdf');
        
        // // Load HTML content
         //$this->pdf->loadHtml($html);
        
        // // (Optional) Setup the paper size and orientation
        // $this->pdf->setPaper('A4', 'landscape');
        
        // // Render the HTML as PDF
        // $this->pdf->render();
        
        // // Output the generated PDF (1 = download and 0 = preview)
        // $this->pdf->stream("welcome.pdf", array("Attachment"=>0));
   }
   
   */
/*
    function convertpdf(){
	$data=$this->comman_data();
	$tourid = $this->uri->segment(3);
	$this->load->model('Destination_page'); 
	$data['destiDetails']=$this->Destination_page->pdfDestiDetails($tourid);
	$this->load->view('pdf',$data);
	$html = $this->output->get_output();	
		
	$this->load->library('pdf');
	
	$this->pdf->loadHtml($html);
	$this->pdf->setPaper('A4', 'portrait');
	$this->pdf->render();
	$this->pdf->stream("Tour Data.pdf", array("Attachment"=> 0));		

	}	 
	  
	  */
	
	
}

?>
