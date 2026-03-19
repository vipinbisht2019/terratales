<?php
if (!defined('BASEPATH'))
  exit('No direct script access allowed'); 
require_once 'dompdf/autoload.inc.php';
use Dompdf\Dompdf as Dompdf;

class Pdf extends Dompdf { 
    public function __construct() { 
	//echo "hi"; die;
        parent::__construct();
    } 
} 
?>