<?php

namespace App\Tests\Controller;

use App\Tests\Support\ControllerTester;

final class RechercheEtudiantCest
{
    public function searchTabsAndFormAdaptToType(ControllerTester $I): void
    {
        $I->amOnPage('/search?type=etudiants');
        $I->see('Étudiants', 'a.btn.bg-white.text-primary');
        $I->see('Familles rémoises', 'a.btn.text-muted');

        $I->see('Rechercher des étudiants pour un échange linguistique');
        $I->seeInSource('Filtrez par nom, bio ou langue.');

        $I->amOnPage('/search?type=familles');
        $I->see('Étudiants', 'a.btn.text-muted');
        $I->see('Familles rémoises', 'a.btn.bg-white.text-primary');
        $I->see('Rechercher des familles pour un échange linguistique');
    }

    public function searchResultsDisplayCorrectly(ControllerTester $I): void
    {
        $I->amOnPage('/search?type=etudiants');

        $I->dontSee('Aucun étudiant trouvé');
        $I->seeElement('.card');

        $I->seeElement('.card img.rounded-circle'); // Avatar
        $I->seeElement('.card h5 a'); // Lien vers le profil
        $I->seeElement('.card .badge'); // Badges
        $I->seeElement('.card .bio-clamp'); // Bio

        $I->seeLink('Contacter');
        $I->see('chat_bubble', '.material-symbols-outlined');
    }

    public function sponsorshipButtonLogic(ControllerTester $I): void
    {
        $I->amOnPage('/search?type=etudiants');
        $I->seeLink('Contacter');
        $I->dontSee('Parrainer');
        $I->dontSee('Parrain');
        $I->dontSee('Parrainé');
    }
}
