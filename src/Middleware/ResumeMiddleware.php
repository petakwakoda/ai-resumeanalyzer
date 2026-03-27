<?php
namespace App\Middleware;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;

class ResumeMiddleware
{
    public function handle(Request $request): ?Response
    {
        
        if (!$request->getSession()->get('resume')) {
            return new Response("Unauthorized", 401);
        }
        $request->getSession()->remove('resume');
        return null; // continue if authorized

    }
}