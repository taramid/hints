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
    #[Route('/', name: 'app_wisdom_random', methods: ['GET'])]
    public function random(WisdomRepository $wisdomRepository, Request $request): Response
    {
        $session = $request->getSession();
        $flashBag = $session->getFlashBag();

        $newWisdomId = $flashBag->get('new_wisdom_id');

        if (!empty($newWisdomId[0])) {
            $wisdom = $wisdomRepository->find($newWisdomId[0]);
        } else {
            $lastWisdomId = $session->get('last_wisdom_id');
            $wisdom = $wisdomRepository->findOneRandomBut($lastWisdomId);
        }

        if ($wisdom) {
            $session->set('last_wisdom_id', $wisdom->id);
        }

        return $this->render('wisdom/random.html.twig', ['wisdom' => $wisdom]);
    }


    #[Route('/new', name: 'app_wisdom_new', methods: ['GET', 'POST'])]
    public function new(Request $request, EntityManagerInterface $entityManager): Response
    {
        $wisdom = new Wisdom();
        $form = $this->createForm(WisdomType::class, $wisdom);

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($wisdom);
            $entityManager->flush();

            $this->addFlash('notice', 'успішно додано :)');

            $this->addFlash('new_wisdom_id', $wisdom->id);

            return $this->redirectToRoute('app_wisdom_random', [], Response::HTTP_SEE_OTHER);
        }

        return $this->render('wisdom/new.html.twig', [
            'form' => $form,
        ]);
    }
}
