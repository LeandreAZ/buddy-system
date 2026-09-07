<?php

namespace App\Entity;

enum EnumEvenement: string
{
    case REVISION = 'Révision';
    case SOIREE_APERO_FETE = 'Soirée apéro / fête';
    case SORTIE_CULTUREL = 'Sortie culturel';
    case SOIREE_INTEGRATION = 'Soirée intégration';
    case SORTIE_SPORTIVE = 'Sortie sportive';
    case ATELIER = 'Atelier';
    case PIQUE_NIQUE = 'Pique-nique';
    case VISITE = 'Visite';
    case RENCONTRE = 'Rencontre';
    case DEBAT = 'Débat';
    case AUTRE = 'Autre';
}
