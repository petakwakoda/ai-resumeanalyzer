<?php
namespace App\Services\Processfiles;

use App\Services\Processfiles\Processfile;

class Extractpdf implements ProcessFile
{

	 public function extract($file)
	 {
      
	  // Initialize and load PDF Parser library 
	  $parser = new \Smalot\PdfParser\Parser();

	  try {
	        
	        $pdf = $parser->parseFile($file);
	        $text = $pdf->getText();
	        $pdfText = nl2br($text);
           
	    } catch (\Exception $e) {
	        echo "Error parsing PDF: " . $e->getMessage();
	    }

	    return $pdfText; 
	 }

}