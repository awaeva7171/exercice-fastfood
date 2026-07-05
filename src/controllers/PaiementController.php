<?php

require_once __DIR__ . '/../services/PaiementService.php';
require_once __DIR__ . '/../repositories/CommandeRepository.php';

function afficherPagePaiement(): void
{
    $commandeId = (int) ($_GET['id'] ?? 0);
    $commande = trouverCommandeParId($commandeId);
    require __DIR__ . '/../../views/client/paiement.php';
}

function traiterPaiement(): void
{
    $commandeId = (int) ($_POST['commande_id'] ?? 0);

    $infosCarte = [
        'numero' => $_POST['numero_carte'] ?? '',
        'expiration' => $_POST['expiration'] ?? '',
        'cvv' => $_POST['cvv'] ?? '',
    ];

    $resultat = payerCommande($commandeId, $infosCarte);

    if ($resultat['succes']) {
        require __DIR__ . '/../../views/client/recu.php';
    } else {
        $erreur = $resultat['erreur'];
        require __DIR__ . '/../../views/client/paiement.php';
    }
}