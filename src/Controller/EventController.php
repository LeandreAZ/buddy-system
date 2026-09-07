<?php

namespace App\Controller;

use App\Entity\Evenement;
use App\Form\EvenementType;
use App\Repository\EvenementRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class EventController extends AbstractController
{
    #[IsGranted('ROLE_USER')]
    #[Route('/event/{id}/join', name: 'app_event_join')]
    public function join(Request $request, Evenement $id, EvenementRepository $evenementRepository, EntityManagerInterface $em): Response
    {
        $evenement = $id;


        $user = $this->getUser();
        if ($user && !$evenement->getParticipants()->contains($user)) {
            $evenement->addParticipant($user);
            $em->persist($evenement);
            $em->flush();
        }

        return $this->redirectToRoute('app_event');
    }

    #[Route('/event', name: 'app_event')]
    public function index(Request $request, EvenementRepository $evenementRepository, EntityManagerInterface $em): Response
    {
        $evenement = new Evenement();
        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $evenement->setUser($this->getUser());
            $evenement->addParticipant($this->getUser());
            $em->persist($evenement);
            $em->flush();

            return $this->redirectToRoute('app_event');
        }

        $type = $request->query->get('type', 'etudiants');
        $recherche = $request->query->get('recherche'); // <--- AJOUT IMPORTANT
        $results = match ($type) {
            'etudiants' => $evenementRepository->findUnfinishedEvents(null, $recherche),
            'user' => $evenementRepository->findUnfinishedEvents($this->getUser(), $recherche),
            default => [],
        };

        return $this->render('event/index.html.twig', [
            'results' => $results,
            'form' => $form->createView(),
            'type' => $type,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/event/{id}/edit', name: 'app_event_edit')]
    public function edit(Evenement $evenement, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$user || ($evenement->getUser()->getId() !== $user->getId() && !$this->isGranted('ROLE_ADMIN'))) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas modifier cet événement.');
        }

        $form = $this->createForm(EvenementType::class, $evenement);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_event');
        }

        return $this->render('event/edit.html.twig', [
            'form' => $form->createView(),
            'evenement' => $evenement,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/event/{id}/delete', name: 'app_event_delete', methods: ['POST'])]
    public function delete(Request $request, Evenement $evenement, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();
        if (!$user || ($evenement->getUser()->getId() !== $user->getId() && !$this->isGranted('ROLE_ADMIN'))) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet événement.');
        }

        if ($this->isCsrfTokenValid('delete'.$evenement->getId(), $request->request->get('_token'))) {
            $em->remove($evenement);
            $em->flush();
        }

        return $this->redirectToRoute('app_event');
    }
}
