<?php

namespace App\Controller;

use App\Entity\EnumNationalite;
use App\Entity\User;
use App\Form\UserAvatarType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;
use Symfony\Component\Validator\Constraints\PasswordStrength;
use Symfony\Contracts\Translation\TranslatorInterface;

final class AccountController extends AbstractController
{
    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/account', name: 'app_account')]
    public function index(): Response
    {
        return $this->render('account/index.html.twig', [
            'controller_name' => 'AccountController',
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/account/edit', name: 'app_account_edit')]
    public function edit(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = $this->getUser();

        $builder = $this->createFormBuilder($user)
            ->add('langue', ChoiceType::class, [
                'label' => $this->translator->trans('account.edit.label.nationality'),
                'choices' => EnumNationalite::cases(),
                'choice_label' => 'value',
            ])
            ->add('centre_interet', TextType::class, [
                'label' => $this->translator->trans('account.edit.label.interests'),
                'required' => false,
            ])
            ->add('bio', TextareaType::class, [
                'label' => $this->translator->trans('account.edit.label.bio'),
                'required' => false,
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'mapped' => false,
                'required' => false,
                'constraints' => [
                    new PasswordStrength([
                        'minScore' => PasswordStrength::STRENGTH_MEDIUM, // Ici je laisse en medium, pour une SAE c'est suffisant :)
                        'message' => $this->translator->trans('account.edit.label.error.password_strength'),
                    ]),
                ],
                'first_options' => [
                    'label' => $this->translator->trans('account.edit.label.password'),
                ],
                'second_options' => [
                    'label' => $this->translator->trans('account.edit.label.confirm_password'),
                ],
                'invalid_message' => $this->translator->trans('account.edit.label.error.password_mismatch'),
            ]);

        if ($user->getParrain()) {
            $builder->add('parrain', CheckboxType::class, [
                'label' => $this->translator->trans('account.edit.label.remove_buddy'),
                'mapped' => false,
                'required' => false,
            ]);
        }

        $form = $builder->getForm();

        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $newPassword = $form->get('plainPassword')->getData();

            if ($newPassword) {
                $hashedPassword = $passwordHasher->hashPassword(
                    $user,
                    $newPassword
                );
                $user->setPassword($hashedPassword);
            }

            if ($form->has('parrain') && true === $form->get('parrain')->getData()) {
                $user->setParrain(null);
            }

            $em->flush();
            $this->addFlash('success', $this->translator->trans('account.edit.success'));

            return $this->redirectToRoute('app_account_edit');
        }

        return $this->render('account/edit.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/account/avatar', name: 'app_account_avatar')]
    public function avatar(
        Request $request,
        EntityManagerInterface $em,
    ): Response {
        $user = $this->getUser();

        $form = $this->createForm(UserAvatarType::class, $user);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $file = $form->get('avatar')->getData();

            if ($file) {
                $user->setAvatar(file_get_contents($file->getPathname()));
                $em->flush();
            }

            return $this->redirectToRoute('app_account');
        }

        return $this->render('account/profile_picture.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/user/avatar/{id}', name: 'user_avatar')]
    public function avatarImage(User $user): Response
    {
        $avatar = stream_get_contents($user->getAvatar());

        return new Response($avatar, 200, [
            'Content-Type' => 'image/png',
        ]);
    }
}
