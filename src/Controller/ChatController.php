<?php

namespace App\Controller;

use App\Entity\Chat;
use App\Entity\Message;
use App\Entity\User;
use App\Repository\ChatRepository;
use App\Repository\MessageRepository;
use App\Repository\UserRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_USER')]
final class ChatController extends AbstractController
{
    #[Route('/chat', name: 'app_chat')]
    public function index(Request $request, ChatRepository $chatRepository): Response
    {
        $chats = $chatRepository->findChatsForUser(
            $this->getUser(),
            $request->query->get('recherche')
        );

        return $this->render('chat/index.html.twig', [
            'chats' => $chats,
        ]);
    }

    #[Route('/chat/{id}/add', name: 'app_chat_add_member', methods: ['GET', 'POST'])]
    public function addMember(
        Request $request,
        Chat $chat,
        UserRepository $userRepository,
        EntityManagerInterface $entityManager,
    ): Response {
        if ($request->isMethod('POST')) {
            $IdUserChoisis = $request->request->all('users');

            foreach ($IdUserChoisis as $userId) { // Je boucle pareil que dans create
                $user = $userRepository->find($userId);

                if ($user && !$chat->getParticipants()->contains($user)) {
                    $chat->addParticipant($user);
                }
            }

            $entityManager->flush();

            return $this->redirectToRoute('app_chat_show', [
                'id' => $chat->getIdChat(),
            ]);
        }

        $users = $userRepository->createQueryBuilder('u') // Ca empêche d'ajouter des users déjà dans le chat
            ->where('u NOT IN (
        SELECT u2.id
        FROM App\Entity\Chat c
        JOIN c.participants u2
        WHERE c = :chat
    )')
            ->setParameter('chat', $chat)
            ->getQuery()
            ->getResult();

        return $this->render('chat/addUser.html.twig', [
            'chat' => $chat,
            'users' => $users,
        ]);
    }

    #[Route('/chat/create', name: 'app_chat_create')]
    public function create(Request $request, UserRepository $userRepository): Response
    {
        $recherche = $request->query->get('recherche');
        $qb = $userRepository->createQueryBuilder('u')
            ->where('u.id != :currentUserId')
            ->setParameter('currentUserId', $this->getUser()->getId());

        if ($recherche) {
            $qb->andWhere('u.nom LIKE :val OR u.prenom LIKE :val')
                ->setParameter('val', '%'.$recherche.'%');
        }

        return $this->render('chat/create.html.twig', [
            'users' => $qb->getQuery()->getResult(),
        ]);
    }

    #[Route('/chat/store', name: 'app_chat_store', methods: ['POST'])]
    public function store(Request $request, UserRepository $userRepository, EntityManagerInterface $entityManager): Response
    {
        $IdUserChoisis = $request->request->all('users');

        $chat = new Chat();
        $chat->addParticipant($this->getUser());

        if (empty($IdUserChoisis)) {
            // S'il ne choisi rien, il est juste redirigé au début de la page..
            return $this->redirectToRoute('app_chat_create');
        }

        foreach ($IdUserChoisis as $userId) { // je boucle l'ajout des user, c'est peut-être pas opti..
            $user = $userRepository->find($userId);
            if ($user) {
                $chat->addParticipant($user);
            }
        }
        $entityManager->persist($chat);
        $entityManager->flush();

        return $this->redirectToRoute('app_chat_show', ['id' => $chat->getIdChat()]);
    }

    #[Route('/chat/{id}', name: 'app_chat_show')]
    public function show(#[MapEntity(expr: 'repository.findOneWithParticipants(id)')] Chat $chat): Response
    {
        if (!$chat->getParticipants()->contains($this->getUser())) {
            throw $this->createAccessDeniedException('Vous ne faites pas partie de ce chat.');
        }

        return $this->render('chat/conversation.html.twig', [
            'chat' => $chat,
        ]);
    }

    #[Route('/chat/contacter/{id}', name: 'app_chat_contacter', requirements: ['id' => '\d{1,3}'])]
    public function contacter(UserRepository $userRepository, User $id, EntityManagerInterface $entityManager): Response
    {
        $chatExistant = $entityManager->getRepository(Chat::class)->VerifyChatWithUser($id, $this->getUser());

        if (!$chatExistant) {
            $chat = new Chat();
            $chat->addParticipant($this->getUser());
            $chat->addParticipant($id); // Doit prendre le User avec l'id

            $entityManager->persist($chat);
            $entityManager->flush();

            $ChatARediriger = $chat;
        } else {
            $chatExistant = $entityManager->getRepository(Chat::class)->getChatWithUser($id, $this->getUser());
            $ChatARediriger = $chatExistant;
        }

        return $this->redirectToRoute('app_chat_show', ['id' => $ChatARediriger->getIdChat()]);
    }

    #[Route('/chat/contacter/quitter/{id}', name: 'app_chat_quitter', requirements: ['id' => '\d{1,3}'])]
    public function quitter(UserRepository $userRepository, Chat $id, EntityManagerInterface $entityManager): Response
    {
        $chat = $id;
        $utilisateur = $this->getUser();

        $chat->removeParticipant($utilisateur);

        $entityManager->persist($chat);
        $entityManager->flush();

        return $this->redirectToRoute('app_chat');
    }

    #[Route('/chat/{id}/messages', name: 'app_chat_messages', methods: ['GET'])]
    public function getMessages(Chat $chat, Request $request, MessageRepository $messageRepo): Response
    {
        // On vérifie que l'user est bien dans le chat
        if (!$chat->getParticipants()->contains($this->getUser())) {
            return $this->json(['error' => 'Accès interdit'], 403);
        }

        $lastId = $request->query->get('lastId', 0);
        $messagesData = [];

        $newMessages = $messageRepo->findNewMessages($chat, $lastId);

        // On transforme les objets Message en tableau simple pour le JSON
        foreach ($newMessages as $message) {
            $messagesData[] = [
                'id' => $message->getIdMessage(),
                'contenu' => $message->getContenu(),
                'envoyeurNom' => $message->getEnvoyeur()->getPrenom().' '.$message->getEnvoyeur()->getNom(),
                'date' => $message->getDateEnvoie()->format('d/m/Y H:i'),
                'isMe' => $message->getEnvoyeur() === $this->getUser(),
            ];
        }

        return $this->json($messagesData);
    }

    #[Route('/chat/{id}/send', name: 'app_chat_send_message', methods: ['POST'])]
    public function sendMessage(Chat $chat, Request $request, EntityManagerInterface $em): Response
    {
        if (!$chat->getParticipants()->contains($this->getUser())) {
            return $this->json(['error' => 'Accès interdit'], 403);
        }

        // On récupère le contenu envoyé par le JS (fetch)
        $data = json_decode($request->getContent(), true);
        $contenu = $data['contenu'] ?? null;

        if (!$contenu || '' === trim($contenu)) {
            return $this->json(['error' => 'Message vide'], 400);
        }

        $message = new Message();
        $message->setContenu($contenu);
        $message->setChat($chat);
        $message->setEnvoyeur($this->getUser());

        $em->persist($message);
        $em->flush();

        return $this->json(['status' => 'success']);
    }
}
