<?php

namespace App\Controller\Admin;

use App\Entity\Evenement;
use App\Entity\Famille;
use App\Entity\User;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Contracts\Translation\TranslatorInterface;

#[AdminDashboard(
    routePath: '/{_locale}/admin',
    routeName: 'admin'
)]
class DashboardController extends AbstractDashboardController
{
    private TranslatorInterface $translator;

    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    #[Route('/admin', name: 'admin_redirect')]
    public function redirectToDashboard(): Response
    {
        // Redirige vers la route 'admin' (définie dans l'attribut AdminDashboard) avec la locale par défaut 'fr'
        return $this->redirectToRoute('admin', ['_locale' => 'fr']);
    }

    public function index(): Response
    {
        return $this->render('admin/index.html.twig');

        // Option 1. You can make your dashboard redirect to some common page of your backend
        //
        // 1.1) If you have enabled the "pretty URLs" feature:
        // return $this->redirectToRoute('admin_user_index');
        //
        // 1.2) Same example but using the "ugly URLs" that were used in previous EasyAdmin versions:
        // $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        // return $this->redirect($adminUrlGenerator->setController(OneOfYourCrudController::class)->generateUrl());

        // Option 2. You can make your dashboard redirect to different pages depending on the user
        //
        // if ('jane' === $this->getUser()->getUsername()) {
        //     return $this->redirectToRoute('...');
        // }

        // Option 3. You can render some custom template to display a proper dashboard with widgets, etc.
        // (tip: it's easier if your template extends from @EasyAdmin/page/content.html.twig)
        //
        // return $this->render('some/path/my-dashboard.html.twig');
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle($this->translator->trans('admin.dashboard.title'))
            ->setFaviconPath('/imgs/buddy.ico')
            ->setLocales([
                'en' => 'English',
                'fr' => 'Français',
            ]);
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard($this->translator->trans('admin.menu.dashboard'), 'fa fa-home');
        yield MenuItem::linkToCrud($this->translator->trans('admin.menu.users'), 'fas fa-user', User::class);
        yield MenuItem::linkToCrud($this->translator->trans('admin.menu.families'), 'fas fa-users', Famille::class);
        yield MenuItem::linkToCrud($this->translator->trans('admin.menu.events'), 'fas fa-calendar', Evenement::class);
        yield MenuItem::linkToRoute('Retour au site', 'fas fa-undo', 'app_home');
    }
}
