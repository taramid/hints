<?php

namespace App\Controller;

use App\Entity\Wisdom;
use App\Form\WisdomType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class WisdomController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $manager
    ) {}

    #[Route('/', name: 'app_wisdom', methods: ['GET'])]
    public function index(): Response
    {
        $wisdom = new Wisdom();
        $wisdomForm = $this->createForm(WisdomType::class, $wisdom, [
            'action' => $this->generateUrl('app_wisdom_create'),
        ]);

        return $this->render('wisdom/index.html.twig', [
            'controller_name' => 'WisdomController',
            'form' => $wisdomForm,
        ]);
    }

    #[Route('/new', name: 'app_wisdom_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        $wisdom = new Wisdom();
        $wisdomForm = $this->createForm(WisdomType::class, $wisdom);

        $wisdomForm->handleRequest($request);
        if ($wisdomForm->isSubmitted() && $wisdomForm->isValid()) {
            $this->manager->persist($wisdom);
            $this->manager->flush();

            return $this->redirectToRoute('app_wisdom');
        }

        // Re-render form with validation errors
        return $this->render('wisdom/index.html.twig', [
            'controller_name' => 'WisdomController',
            'form' => $wisdomForm,
        ]);
    }
}
