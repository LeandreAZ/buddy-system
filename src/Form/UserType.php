<?php

namespace App\Form;

use App\Entity\EnumNationalite;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\BirthdayType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\EmailType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Validator\Constraints\PasswordStrength;
use Symfony\Contracts\Translation\TranslatorInterface;

class UserType extends AbstractType
{
    private TranslatorInterface $translator;

    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('prenom', TextType::class, [
                'label' => $this->translator->trans('register.label.prenom'),
            ])
            ->add('nom', TextType::class, [
                'label' => $this->translator->trans('register.label.nom'),
            ])
            ->add('dateNais', BirthdayType::class, [
                'label' => $this->translator->trans('register.label.dateNais'),
            ])
            ->add('genre', ChoiceType::class, [
                'label' => $this->translator->trans('register.label.genre'),
                'choices' => [
                    'Homme' => $this->translator->trans('register.label.homme'),
                    'Femme' => $this->translator->trans('register.label.femme'),
                    'Autre' => $this->translator->trans('register.label.autre'),
                ],
            ])
            ->add('centreInteret', TextType::class, [
                'label' => $this->translator->trans('register.label.centreInteret'),
            ])
            ->add('adresse', TextType::class, [
                'label' => $this->translator->trans('register.label.adresse'),
            ])
            ->add('CP', TextType::class, [
                'label' => $this->translator->trans('register.label.cp'),
                'required' => false,
            ])
            ->add('ville', TextType::class, [
                'label' => $this->translator->trans('register.label.ville'),
            ])
            ->add('nationalite', EnumType::class, [
                'class' => EnumNationalite::class,
                'choice_label' => fn (EnumNationalite $choice) => $choice->value,
                'label' => $this->translator->trans('register.label.nationalite'),
            ])
            ->add('langue', EnumType::class, [
                'class' => EnumNationalite::class,
                'choice_label' => fn (EnumNationalite $choice) => $choice->value,
                'label' => $this->translator->trans('register.label.langue'),
            ])
            ->add('etranger', CheckboxType::class, [
                'label' => $this->translator->trans('register.label.etranger'),
                'required' => false,
            ])
            ->add('numINE', TextType::class, [
                'label' => $this->translator->trans('register.label.numINE'),
            ])
            ->add('login', EmailType::class, [
                'label' => $this->translator->trans('register.label.email'),
                'attr' => ['placeholder' => $this->translator->trans('register.placeholder.email')],
            ])
            ->add('plainPassword', RepeatedType::class, [
                'type' => PasswordType::class,
                'invalid_message' => $this->translator->trans('register.error.password.mismatch'),
                'options' => ['attr' => ['class' => 'password-field']],
                'required' => true,
                'first_options' => ['label' => $this->translator->trans('register.label.password')],
                'second_options' => ['label' => $this->translator->trans('register.label.confirm_password')],
                'mapped' => false,
                'constraints' => [
                    new PasswordStrength([
                        'minScore' => PasswordStrength::STRENGTH_MEDIUM,
                        'message' => $this->translator->trans('register.error.password.strength'),
                    ]),
                ],
            ])
        ;
    }
}
