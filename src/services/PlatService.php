<?php

require_once __DIR__ . '/../repositories/PlatRepository.php';
require_once __DIR__ . '/../enums/ErreurMessage.php';

function listerMenu(): array
{
    return trouverTousLesPlats();
}

function ajouterPlatAuCatalogue(string $nom, float $prix, string $description): array
{
    if (trim($nom) === '' || $prix <= 0) {
        return ['succes' => false, 'erreur' => ErreurMessage::CHAMP_REQUIS->value];
    }

    $id = insererPlat($nom, $prix, $description);
    return ['succes' => true, 'plat_id' => $id];
}