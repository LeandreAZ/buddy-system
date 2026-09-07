<?php

namespace App\Controller\Admin;

use App\Entity\Famille;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class FamilleCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Famille::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.family.singular')
            ->setEntityLabelInPlural('admin.family.plural');
    }

    public function configureFields(string $pageName): iterable
    {
        yield TextField::new('lien', 'admin.family.fields.discord');
        yield TextField::new('nom', 'admin.family.fields.name');
        yield TextareaField::new('bio', 'admin.family.fields.bio');

        yield AssociationField::new('membres', 'admin.family.fields.members_manage')
            ->onlyOnForms()
            ->setFormTypeOption('by_reference', false)
            ->setFormTypeOption('choice_label', function ($user) {
                return $user->getNom().' '.$user->getPrenom();
            });

        yield IntegerField::new('membres', 'admin.family.fields.members_count')
            ->onlyOnIndex()
            ->formatValue(function ($value, $entity) {
                return count($entity->getMembres());
            });
    }
}
