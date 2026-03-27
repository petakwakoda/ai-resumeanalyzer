<?php
namespace App\Services\Processfiles;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Services\Processfiles\Extractpdf;
use App\Services\Processfiles\Extractword;

class Filextracter
{
  
  public function extractFile($file)
  {

   $fileType = pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION);

	switch ($fileType) {
            case 'pdf':
               
                $fileprocess = new Extractpdf();
                return $fileprocess->extract($file);

            case 'doc':
                $fileprocess = new Extractword();
                return $fileprocess->extract($file);

            case 'docx':
                $fileprocess = new Extractword();
                return $fileprocess->extract($file);

            default:
                echo "cannot extract file type"; die();
        }
  }
	
}