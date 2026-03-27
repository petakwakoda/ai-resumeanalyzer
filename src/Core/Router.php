<?php
namespace App\Core;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\RequestContext;
use Symfony\Component\Routing\RouteCollection;
use Symfony\Component\Routing\Matcher\UrlMatcher;
use Symfony\Component\Routing\Exception\MethodNotAllowedException;
use Symfony\Component\Routing\Exception\ResourceNotFoundException;
use Symfony\Component\Routing\Exception\NoConfigurationException;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\NativeSessionStorage;
use Symfony\Component\HttpFoundation\Session\Attribute\AttributeBag;
use Symfony\Component\HttpFoundation\Session\Flash\FlashBag;


class Router
{
   public function __invoke(RouteCollection $routes)
  {
    $context = new RequestContext();
	$request = Request::createFromGlobals();

    // Configure session storage (using native PHP sessions by default)
    $storage = new NativeSessionStorage();
    $session = new Session($storage, new AttributeBag(), new FlashBag());

    // Start the session
    $session->start();

    // Attach session to request
    $request->setSession($session);

	$context->fromRequest($request);

	// Routing can match routes with incoming requests
	$matcher = new UrlMatcher($routes, $context);

     try {

            $arrayUri = explode('?', $_SERVER['REQUEST_URI']);
            $matcher = $matcher->match($request->getPathInfo());
            array_walk($matcher, function(&$param) {
                if(is_numeric($param)) {
                    $param = (int) $param;
                }
            });
          

           $params = (array_slice($matcher, 1, -1));

           // Run middleware if defined
           if (!empty($matcher['middleware'])) { 
             $params = (array_slice($matcher, 2, -1));
             foreach ($matcher['middleware'] as $middlewareClass) {
                $middleware = new $middlewareClass();
                $response = $middleware->handle($request);
                if ($response instanceof Response) {
                    $response->send();
                    exit;
                }
              }

            }

           $className = $matcher['controller'][0];
           $classInstance = new $className();

           $filextracter = new \App\Services\Processfiles\Filextracter();
            if($matcher['controller'][1] == 'send_resume'){
                $classInstance->setFileExtracter($filextracter);
            }

           $params = array_merge($params, array('routes' => $routes, 'request' => $request));
           call_user_func_array(array($classInstance, $matcher['controller'][1]), $params);
            
        }catch (MethodNotAllowedException $e) {
            echo 'Route method is not allowed.';
        } catch (ResourceNotFoundException $e) {
            echo 'Route does not exist.';
        } catch (NoConfigurationException $e) {
            echo 'Configuration does not exists.';
        }

    }


}	


// Invoke
$router = new Router();
$router($routes);