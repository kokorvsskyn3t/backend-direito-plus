<?php

namespace App\Controller;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class MainController
{
    #[Route('/', name: 'app_main')]
    public function index(): Response
    {
        return new Response('<html><body>Welcome to the main page!</body></html>');
    }
}
