<?php

require_once __DIR__ . '/../services/PlatService.php';
require_once __DIR__ . '/../services/CommandeService.php';
require_once __DIR__ . '/../repositories/CommandeRepository.php';

function afficherMenu(): void
{
    $plats = listerMenu();
    require __DIR__ . '/../../views/client/menu.php';
}

function traiterPasserCommande(): void
{
    session_start();
    $clientId = $_SESSION['client_id'] ?? null;
    $panier = $_SESSION['panier'] ?? [];

    $resultat = passerCommande($clientId, $panier);

    if ($resultat['succes']) {
        $_SESSION['panier'] = [];
        header("Location: /commande/paiement?id={$resultat['commande_id']}");
    } else {
        $erreur = $resultat['erreur'];
        require __DIR__ . '/../../views/client/menu.php';
    }
}

function afficherHistorique(): void
{
    session_start();
    $clientId = $_SESSION['client_id'] ?? null;
    $commandes = trouverCommandesParClient($clientId);
    require __DIR__ . '/../../views/client/historique.php';
}