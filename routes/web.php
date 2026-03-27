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