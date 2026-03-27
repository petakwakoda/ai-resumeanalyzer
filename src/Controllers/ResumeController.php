<?php
namespace App\Controllers;

use App\Core\View;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\HttpFoundation\Cookie;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\File\UploadedFile;

class ResumeController
{

  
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

    View::render('pages.upload');
  }



}