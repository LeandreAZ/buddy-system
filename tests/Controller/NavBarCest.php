<?php

namespace App\Tests\Controller;

use App\Tests\Support\ControllerTester;

final class NavBarCest
{
    public function navbarIsDisplayedWithExpectedLinks(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->seeElement('nav.navbar');
        $I->seeNumberOfElements('nav.navbar ul.navbar-nav > li.nav-item', 6);

        // Liens existants
        $I->seeLink('Accueil');
        $I->seeLink('Recherche d’étudiants');
        $I->seeLink('Sorties / Événements');
        $I->seeLink('Chat');
        $I->seeLink('Compte');
        $I->see('FR', '.nav-link');
        $I->seeLink('Français');
        $I->seeLink('English');
    }

    public function navbarShowsLoginButtonWhenNotAuthenticated(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->see('Se connecter', '.btn-primary');
        $I->dontSee('Se déconnecter');
    }

    public function canSwitchToEnglish(ControllerTester $I): void
    {
        $I->amOnPage('/');
        $I->click('English');

        $I->seeCurrentUrlEquals('/en/');
        $I->see('EN', '.nav-link');
        $I->seeLink('Home');
    }
}
