<?php

namespace App\Tests\Controller;

use App\Tests\Support\ControllerTester;

final class EventCest
{
    public function anonymousUserSeesListButNoRestrictedControls(ControllerTester $I): void
    {
        $I->amOnPage('/event?type=etudiants');

        $I->see('Sorties / Événements', 'title');
        $I->see('Liste des événements', 'h2');
        $I->see('Rechercher un événement');

        $I->dontSee('Mes événements');
        $I->dontSee('Tous les événements');
        $I->dontSeeElement('form[name="event"]');
    }

    public function eventCardDisplaysCorrectly(ControllerTester $I): void
    {
        $I->amOnPage('/event?type=etudiants');
        $I->dontSee('Aucun événement trouvé');

        $I->seeElement('.card');
        $I->see('location_on', '.material-symbols-outlined');
        $I->see('Organisé par');
        $I->seeLink('Rejoindre');
        $I->seeElement('.btn-success');
    }
}
