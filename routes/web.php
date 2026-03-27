<?php

use Symfony\Component\Routing\Route;
use Symfony\Component\Routing\RouteCollection;

$routes = new RouteCollection();


$routes->add('home', new Route(APP_NAME.'/', [
       'controller' => ['App\Controllers\ResumeController', 'index']
     ], [], [], '', [], ['GET']));


$routes->add('upload', new Route(APP_NAME.'/upload', [
       'controller' => ['App\Controllers\ResumeController', 'upload']
     ], [], [], '', [], ['GET']));

$routes->add('resume_send', new Route(APP_NAME.'/resume_send', [
       'controller' => ['App\Controllers\ResumeController', 'send_resume']
     ], [], [], '', [], ['POST']));

$routes->add('resume', new Route(APP_NAME.'/resume', [
       'controller' => ['App\Controllers\ResumeController', 'resume'],
       'middleware' => ['App\Middleware\ResumeMiddleware']
     ], [], [], '', [], ['GET']));