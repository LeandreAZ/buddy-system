<?php

namespace App\Controller;

use App\Entity\Famille;
use App\Entity\User;
use App\Form\FamilleType;
use App\Repository\ChatRepository;
use App\Repository\FamilleRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\HiddenType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Contracts\Translation\TranslatorInterface;

final class SearchController extends AbstractController
{
    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    #[Route('/search', name: 'app_search')]
    public function index(
        Request $request,
        UserRepository $userRepository,
        FamilleRepository $familleRepository,
        ChatRepository $chatRepository,
    ): Response {
        $type = $request->query->get('type', 'etudiants');
        $recherche = $request->query->get('recherche');

        if ($recherche) {
            $results = match ($type) {
                'etudiants' => $userRepository->searchByName($recherche),
                'familles' => $familleRepository->searchByName($recherche),
                'chats' => $chatRepository->searchByName($recherche),
                default => [],
            };
        } else {
            $results = match ($type) {
                'etudiants' => $userRepository->findAll(),
                'familles' => $familleRepository->findAllWithMembres(),
                'chats' => $chatRepository->findAll(),
                default => [],
            };
        }

        return $this->render('search/index.html.twig', [
            'type' => $type,
            'results' => $results,
            'recherche' => $recherche,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/join/{famille}', name: 'app_join_famille', methods: ['POST'])]
    public function joinFamille(Famille $famille, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if (!$famille->getMembres()->contains($user)) {
            $famille->addMembre($user);
            $em->flush();
        }

        return $this->redirectToRoute('app_search', ['type' => 'familles']);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/quit/{famille}', name: 'app_quit_famille', methods: ['POST'])]
    public function quitFamille(Famille $famille, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        if ($famille->getFondateur()->getId() === $user->getId()) {
            return $this->redirectToRoute('app_search', ['type' => 'familles']);
        }

        if ($famille->getMembres()->contains($user)) {
            $famille->removeMembre($user);
            $em->flush();
        }

        return $this->redirectToRoute('app_search', ['type' => 'familles']);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/remove/{famille}/user', name: 'app_remove_famille', methods: ['POST'])]
    public function removeFamilleUser(Request $request, Famille $famille, EntityManagerInterface $em, UserRepository $userRepository): Response
    {
        $userConnected = $this->getUser();

        $userId = $request->request->get('user_id');
        $user = $userRepository->find($userId);

        if ($user->getId() === $famille->getFondateur()->getId() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer le fondateur de la famille');
        }

        if ($user->getId() !== $userConnected->getId() && $userConnected->getId() !== $famille->getFondateur()->getId() && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Vous ne pouvez pas supprimer cet utilisateur');
        }

        if ($this->isCsrfTokenValid('remove_famille_'.$user->getId(), $request->request->get('_token'))) {
            if ($famille->getMembres()->contains($user)) {
                $famille->removeMembre($user);
                $em->flush();
            }
        }

        return $this->redirectToRoute('app_search_famille', ['famille' => $famille->getId()]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/search/{id}', name: 'app_search_profile_id', requirements: ['id' => '\d{1,3}'])]
    public function show(User $user): Response
    {
        return $this->render('search/search_profile.html.twig', ['user' => $user]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/search/{id}/sponsor', name: 'app_search_sponsor', requirements: ['id' => '\d{1,3}'])]
    public function parrainer(User $id, Request $request, EntityManagerInterface $em): Response
    {
        $user = $this->getUser();

        $form = $this->createFormBuilder($id)
            ->add('parrain', HiddenType::class, [
                'data' => $user->getId(),
                'mapped' => false,
            ])
            ->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $id->setParrain($user);
            $em->flush();

            $this->addFlash('success', $this->translator->trans('account.sponsor.message_sponsor'));

            return $this->redirectToRoute('app_search_sponsor', ['id' => $id->getId()]);
        }

        return $this->render('search/sponsor.html.twig', [
            'form' => $form->createView(), 'user' => $id,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/famille/create', name: 'app_famille_create', requirements: ['id' => '\d{1,3}'])]
    public function createFamille(Request $request, EntityManagerInterface $entityManager): Response
    {
        $famille = new Famille();
        $famille->addMembre($this->getUser());
        $famille->setFondateur($this->getUser());

        $form = $this->createForm(FamilleType::class, $famille);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($famille);
            $entityManager->flush();

            return $this->redirectToRoute('app_search');
        }

        return $this->render('famille/create.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/famille/{famille}', name: 'app_search_famille', requirements: ['id' => '\d{1,3}'])]
    public function show_famille(Famille $famille): Response
    {
        $membres = $famille->getMembres();

        return $this->render('famille/index.html.twig', [
            'famille' => $famille,
            'membres' => $membres,
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/famille/{id}/edit', name: 'app_famille_edit', requirements: ['id' => '\d{1,3}'])]
    public function editFamille(Request $request, Famille $id, EntityManagerInterface $entityManager): Response
    {
        $famille = $id;

        $form = $this->createForm(FamilleType::class, $famille);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            return $this->redirectToRoute('app_search');
        }

        return $this->render('famille/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
