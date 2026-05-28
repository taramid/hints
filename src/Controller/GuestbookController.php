<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class GuestbookController extends AbstractController
{
    #[Route('/guestbook', name: 'app_guestbook')]
    public function index(): Response
    {
        return $this->render('guestbook/index.html.twig', [
            'controller_name' => 'GuestbookController',
        ]);
    }
}
