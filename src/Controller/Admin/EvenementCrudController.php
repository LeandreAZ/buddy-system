<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateTimeField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class EvenementCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Evenement::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.event.singular')
            ->setEntityLabelInPlural('admin.event.plural');
    }

    public function configureFields(string $pageName): iterable
    {
        yield IdField::new('id')->hideOnForm();

        yield TextField::new('nom', 'admin.event.fields.name');
        yield TextField::new('lieu', 'admin.event.fields.place');

        yield DateTimeField::new('date_deb', 'admin.event.fields.start_date');
        yield DateTimeField::new('date_fin', 'admin.event.fields.end_date');

        yield TextareaField::new('description', 'admin.event.fields.description');

        yield AssociationField::new('user', 'admin.event.fields.organizer')
            ->setFormTypeOption(
                'choice_label',
                fn ($u) => ucfirst($u->getNom().' '.$u->getPrenom())
            )
            ->formatValue(function ($value, $entity) {
                if (!$entity->getUser()) {
                    return 'admin.event.unknown';
                }

                return ucfirst($entity->getUser()->getNom());
            });

        yield AssociationField::new('participants', 'admin.event.fields.participants_manage')
            ->onlyOnForms()
            ->setFormTypeOption('by_reference', false)
            ->setFormTypeOption('choice_label', function ($user) {
                return $user->getNom().' '.$user->getPrenom();
            });

        yield IntegerField::new('participants', 'admin.event.fields.participants_count')
            ->onlyOnIndex()
            ->formatValue(function ($value, $entity) {
                return count($entity->getParticipants());
            });
    }
}
