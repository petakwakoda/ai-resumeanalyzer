<?php
namespace App\Controllers;

use App\Core\View;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\UploadedFile;
use App\Services\Processfiles\Filextracter;

class ResumeController
{
 
  private Filextracter $filextracter;

  public function setFileExtracter(Filextracter $filextracter)
  {
     $this->filextracter = $filextracter;
  }

  public function index(Request $request, RouteCollection $routes)
  {
   
  	View::render('pages.home', [
          'routes' => [
            'upload' => $routes->get('upload')->getPath()
          ]
  	]);

  }

  public function upload(Request $request, RouteCollection $routes)
  {

    View::render('pages.upload', [
          'routes' => [
            'resume_send' => $routes->get('resume_send')->getPath()
        ]
      ]);
  }

  public function send_resume(Request $request, RouteCollection $routes)
 {

    $jobTitle = $request->request->get('job-title');
    $description = preg_replace('/([\\x00-\\x1F\\x7F]|[^a-zA-Z0-9\s])/', '', $request->request->get('description'));
    $file = $request->files->get('resume');
    $this->validateFile($file);
    $theFile = $this->filextracter->extractFile($file);

    if($theFile){
      $request->getSession()->set('resume', 'resume');
      $request->getSession()->set('res_file', $theFile);
      $request->getSession()->set('jobTitle', $jobTitle);
      $request->getSession()->set('description', $description);
      header("Location: " . "/ai-resumeanalyzer/resume");
    }

 }

 public function resume(Request $request, RouteCollection $routes)
 {
   
   $jobTitle = $request->getSession()->get('jobTitle');
   $description = $request->getSession()->get('description');
   $res_file = ($request->getSession()->get('res_file'))?
                                   strip_tags($request->getSession()->get('res_file')) : '';

   $res_file_filter = preg_replace('/([\\x00-\\x1F\\x7F]|[^a-zA-Z0-9\s])/', '', $res_file);
   View::render('pages.resume', [
    
     'resumeFile' => $res_file_filter, 
     'jobTitle' => $jobTitle, 
     'description' =>$description
     ]);
 }

 public function validateFile($file)
  {
       
        $fileName = $file->getClientOriginalName();
        $fileType = pathinfo($file->getClientOriginalName(), PATHINFO_EXTENSION);
        $allowTypes = array('pdf','doc','docx'); 
        if(!in_array($fileType, $allowTypes)){
          $statusMsg = '<p>Sorry, This is not a supported file format</p>';
          echo $statusMsg; exit();
        }
  }

}