<?php

namespace App\Form;

use App\Entity\EnumEvenement;
use App\Entity\Evenement;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateTimeType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

class EvenementType extends AbstractType
{
    private TranslatorInterface $translator;

    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('nom', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => $this->translator->trans('event_form.placeholder.nom'),
                ],
            ])
            ->add('description', TextareaType::class, [
                'label' => false,
                'required' => false,
                'attr' => [
                    'placeholder' => $this->translator->trans('event_form.placeholder.description'),
                ],
            ])
            ->add('lieu', TextType::class, [
                'label' => false,
                'attr' => [
                    'placeholder' => $this->translator->trans('event_form.placeholder.lieu'),
                ],
            ])
            ->add('dateDeb', DateTimeType::class, [
                'label' => false,
                'widget' => 'single_text',
            ])
            ->add('dateFin', DateTimeType::class, [
                'label' => false,
                'widget' => 'single_text',
                'required' => false,
            ])
            ->add('type', ChoiceType::class, [
                'choices' => EnumEvenement::cases(),
                'choice_label' => 'value',
                'label' => false,
                'placeholder' => $this->translator->trans('event_form.placeholder.type'),
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Evenement::class,
        ]);
    }
}
