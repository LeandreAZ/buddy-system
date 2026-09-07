<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Routing\Generator\UrlGeneratorInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

class ChatbotController extends AbstractController
{
    private TranslatorInterface $translator;

    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    #[Route('/api/chatbot', name: 'api_chatbot', methods: ['POST'])]
    public function index(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true);
        $locale = $data['locale'] ?? 'fr';
        $request->setLocale($locale);

        $faq = [
            'searche_sponsor' => [
                'label' => $this->translator->trans('chatbot.searche_sponsor.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.searche_sponsor.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_search', ['type' => 'etudiants', '_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'create_event' => [
                'label' => $this->translator->trans('chatbot.create_event.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.create_event.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_event', ['_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'edit_profile' => [
                'label' => $this->translator->trans('chatbot.edit_profile.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.edit_profile.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_account_edit', ['_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'contact_user' => [
                'label' => $this->translator->trans('chatbot.contact_user.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.contact_user.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_chat', ['_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'join_family' => [
                'label' => $this->translator->trans('chatbot.join_family.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.join_family.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_search', ['type' => 'familles', '_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'create_account' => [
                'label' => $this->translator->trans('chatbot.create_account.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.create_account.response', [], null, $locale),
                'redirect' => $this->generateUrl('app_user_register', ['_locale' => $locale], UrlGeneratorInterface::ABSOLUTE_URL),
            ],
            'intnal_student_sopnsor' => [
                'label' => $this->translator->trans('chatbot.intnal_student_sopnsor.label', [], null, $locale),
                'response' => $this->translator->trans('chatbot.intnal_student_sopnsor.response', [], null, $locale),
            ],
        ];

        $choice = $data['choice'] ?? null;

        if ($choice && isset($faq[$choice])) {
            return $this->json([
                'response' => $faq[$choice]['response'],
                'redirect' => $faq[$choice]['redirect'] ?? null,
                'options' => true,
            ]);
        }

        $buttons = [];
        foreach ($faq as $key => $item) {
            $buttons[] = ['code' => $key, 'label' => $item['label']];
        }

        $user = $this->getUser();
        $prenom = $user ? $user->getPrenom() : $this->translator->trans('chatbot.visiteur', [], null, $locale);

        $intro = $this->translator->trans('chatbot.hello', [], null, $locale)
            .$prenom
            .$this->translator->trans('chatbot.help', [], null, $locale);

        return $this->json([
            'intro' => $intro,
            'buttons' => $buttons,
        ]);
    }
}
