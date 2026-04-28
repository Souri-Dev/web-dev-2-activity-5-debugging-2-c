<?php

namespace App\Controller;

use Doctrine\DBAL\Connection;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home', methods: ['GET'])]
    public function index(Request $request, Connection $connection): Response
    {

        $clientip = $request->getClientIp();

        $projectDir = $this->getParameter('kernel.project_dir');

        return $this->render('home/index.html.twig', [
            'user_name' => 'Examinee Section A',
            'client_ip' => $clientip,
        ]);
    }
}
