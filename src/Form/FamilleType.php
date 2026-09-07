<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class FamilleType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('lien', TextType::class, [
                'label' => 'famille_form.lien',
                'required' => false,
            ])
            ->add('nom', TextType::class, [
                'label' => 'famille_form.nom',
                'required' => true,
            ])
            ->add('bio', TextType::class, [
                'label' => 'famille_form.bio',
                'required' => false,
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            // Configure your form options here
        ]);
    }
}
