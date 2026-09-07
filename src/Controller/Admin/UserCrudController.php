<?php

namespace App\Controller\Admin;

use App\Entity\EnumNationalite;
use App\Entity\User;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\EntityRepository;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\BooleanField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\CountryField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\Field;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class UserCrudController extends AbstractCrudController
{
    public function __construct(private UserPasswordHasherInterface $passwordHasher)
    {
    }

    public static function getEntityFqcn(): string
    {
        return User::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('admin.user.singular')
            ->setEntityLabelInPlural('admin.user.plural');
    }

    public function configureFields(string $pageName): iterable
    {
        // Je récupère les choix de l'énumération EnumNationalite
        $nationalites = [];
        foreach (EnumNationalite::cases() as $enum) {
            $nationalites[$enum->value] = $enum;
        }

        yield IdField::new('id')->hideOnForm();
        yield TextField::new('nom', 'admin.user.fields.lastname');
        yield TextField::new('prenom', 'admin.user.fields.firstname');
        yield DateField::new('datenais', 'admin.user.fields.birthdate')->hideOnIndex();
        yield TextField::new('adresse', 'admin.user.fields.address')->hideOnIndex();
        yield TextField::new('ville', 'admin.user.fields.city')->hideOnIndex();
        yield TextField::new('cp', 'admin.user.fields.postcode')->hideOnIndex();

        // Remplacement de CountryField par ChoiceField pour la Nationalité et la Langue
        yield ChoiceField::new('langue', 'admin.user.fields.language')
            ->setChoices($nationalites)
            ->renderAsNativeWidget();

        yield ChoiceField::new('nationalite', 'admin.user.fields.nationality')
            ->setChoices($nationalites)
            ->renderAsNativeWidget();


        yield ChoiceField::new('genre', 'admin.user.fields.gender')
            ->setChoices([
                'admin.user.gender.male' => 'Homme',
                'admin.user.gender.female' => 'Femme',
                'admin.user.gender.other' => 'Autre',
            ])
            ->renderAsBadges();

        yield ChoiceField::new('roles', 'admin.user.fields.roles')
            ->setChoices([
                'admin.user.roles.admin' => 'ROLE_ADMIN',
                'admin.user.roles.foreign' => 'ROLE_ETRANGER',
                'admin.user.roles.local' => 'ROLE_LOCAL',
                'admin.user.roles.user' => 'ROLE_USER',
            ])
            ->allowMultipleChoices()
            ->renderAsBadges();

        yield BooleanField::new('etranger', 'admin.user.fields.is_foreign')
            ->renderAsSwitch(false);

        yield TextareaField::new('bio', 'admin.user.fields.bio')->hideOnIndex();
        yield TextareaField::new('centre_interet', 'admin.user.fields.interests')->hideOnIndex();
        yield TextField::new('num_ine', 'admin.user.fields.ine');

        yield AssociationField::new('parrain', 'admin.user.fields.sponsor')
            ->setFormTypeOption('choice_label', function ($user) {
                return $user->getNom().' '.$user->getPrenom();
            })
            ->setFormTypeOption('query_builder', function (EntityRepository $er) {
                return $er->createQueryBuilder('u')
                    ->orderBy('u.nom', 'ASC')
                    ->addOrderBy('u.prenom', 'ASC');
            })
            ->formatValue(function ($value, $entity) {
                return $entity->getParrain()
                    ? $entity->getParrain()->getNom().' '.$entity->getParrain()->getPrenom()
                    : '';
            })
            ->hideOnIndex();

        yield TextField::new('login', 'admin.user.fields.login');
    }

    public function updateEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if (!$entityInstance instanceof User) {
            parent::updateEntity($entityManager, $entityInstance);

            return;
        }

        $this->setUserPassword($entityInstance);
        parent::updateEntity($entityManager, $entityInstance);
    }

    public function persistEntity(EntityManagerInterface $entityManager, $entityInstance): void
    {
        if ($entityInstance instanceof User) {
            $this->setUserPassword($entityInstance);
        }
        parent::persistEntity($entityManager, $entityInstance);
    }

    public function setUserPassword(User $entityInstance): void
    {
        $request = $this->getContext()->getRequest();
        $submitted = $request->request->all('User');
        $plainPassword = isset($submitted['plainPassword']) ? (string) $submitted['plainPassword'] : '';

        if ('' !== $plainPassword) {
            $entityInstance->setPassword(
                $this->passwordHasher->hashPassword($entityInstance, $plainPassword)
            );
        }
    }
}
