<?php

namespace App\Controller;

use App\Entity\Wisdom;
use App\Form\WisdomType;
use App\Repository\WisdomRepository;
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
    public function index(WisdomRepository $wisdomRepository, Request $request): Response
    {
        $session = $request->getSession();
        $lastWisdomId = $session->get('last_wisdom_id');

        // Check if we should show the newly created wisdom
        $newWisdomId = $this->get('request_stack')->getCurrentRequest()->getSession()->getFlashBag()->get('new_wisdom_id');
        if ($newWisdomId) {
            $wisdom = $wisdomRepository->find($newWisdomId[0]);
        } else {
            $wisdom = $wisdomRepository->findOneRandom($lastWisdomId);
        }

        if ($wisdom) {
            $session->set('last_wisdom_id', $wisdom->getId());
        }

        return $this->render('wisdom/index.html.twig', ['wisdom' => $wisdom]);
    }

    #[Route('/new', name: 'app_wisdom_new', methods: ['GET'])]
    public function new(): Response
    {
        $wisdomForm = $this->createForm(WisdomType::class, new Wisdom(), [
            'action' => $this->generateUrl('app_wisdom_create'),
        ]);

        return $this->render('wisdom/new.html.twig', [
            'form' => $wisdomForm,
        ]);
    }

    #[Route('/create', name: 'app_wisdom_create', methods: ['POST'])]
    public function create(Request $request): Response
    {
        $wisdom = new Wisdom();
        $wisdomForm = $this->createForm(WisdomType::class, $wisdom);

        $wisdomForm->handleRequest($request);
        if ($wisdomForm->isSubmitted() && $wisdomForm->isValid()) {
            $this->manager->persist($wisdom);
            $this->manager->flush();

            $request->getSession()->getFlashBag()->add('new_wisdom_id', $wisdom->getId());

            return $this->redirectToRoute('app_wisdom');
        }

        // Re-render form with validation errors
        return $this->render('wisdom/index.html.twig', [
            'controller_name' => 'WisdomController',
            'form' => $wisdomForm,
        ]);
    }
}
