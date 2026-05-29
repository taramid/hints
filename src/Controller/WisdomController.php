<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WisdomController extends AbstractController
{
    #[Route('/wisdom', name: 'app_wisdom')]
    public function index(): Response
    {
        return $this->render('wisdom/index.html.twig', [
            'controller_name' => 'WisdomController',
        ]);
    }
}
