<?php

namespace App\Entity;

enum EnumNationalite: string
{
    // Europe
    case fr = 'Français';
    case de = 'Allemand';
    case es = 'Espagnol';
    case it = 'Italien';
    case pt = 'Portugais';
    case be = 'Belge';
    case nl = 'Néerlandais';
    case lu = 'Luxembourgeois';
    case ch = 'Suisse';
    case at = 'Autrichien';
    case uk = 'Britannique';
    case ie = 'Irlandais';
    case dk = 'Danois';
    case se = 'Suédois';
    case no = 'Norvégien';
    case fi = 'Finlandais';
    case is = 'Islandais';
    case pl = 'Polonais';
    case cz = 'Tchèque';
    case sk = 'Slovaque';
    case hu = 'Hongrois';
    case ro = 'Roumain';
    case bg = 'Bulgare';
    case gr = 'Grec';
    case tr = 'Turc';
    case hr = 'Croate';
    case rs = 'Serbe';
    case si = 'Slovène';
    case ba = 'Bosniaque';
    case mk = 'Macédonien';
    case al = 'Albanais';
    case ee = 'Estonien';
    case lv = 'Letton';
    case lt = 'Lituanien';
    case ua = 'Ukrainien';
    case by = 'Biélorusse';
    case md = 'Moldave';

    // Amériques
    case us = 'Américain';
    case ca = 'Canadien';
    case mx = 'Mexicain';

    case ar = 'Argentin';
    case br = 'Brésilien';
    case cl = 'Chilien';
    case uy = 'Uruguayen';
    case py = 'Paraguayen';
    case bo = 'Bolivien';
    case pe = 'Péruvien';
    case ec = 'Équatorien';
    case co = 'Colombien';
    case ve = 'Vénézuélien';
    case gy = 'Guyanais';
    case sr = 'Surinamais';

    case cu = 'Cubain';
    case ht = 'Haïtien';
    case do = 'Dominicain';
    case jm = 'Jamaïcain';
}
