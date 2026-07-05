<?php

require_once __DIR__ . '/../repositories/CommandeRepository.php';
require_once __DIR__ . '/../repositories/PlatRepository.php';
require_once __DIR__ . '/../repositories/LivreurRepository.php';
require_once __DIR__ . '/../enums/StatutCommande.php';
require_once __DIR__ . '/../enums/StatutLivreur.php';
require_once __DIR__ . '/../enums/ErreurMessage.php';

/**
 * Scénario 1 : "Passer une Commande"
 * $panier est un tableau [ ['plat_id' => int, 'quantite' => int], ... ]
 */
function passerCommande(int $clientId, array $panier): array
{
    if (empty($panier)) {
        return ['succes' => false, 'erreur' => ErreurMessage::PANIER_VIDE->value];
    }

    // RG2 : vérifier la disponibilité de chaque plat
    foreach ($panier as $ligne) {
        $plat = trouverPlatParId($ligne['plat_id']);
        if (!$plat || !$plat['disponible']) {
            return ['succes' => false, 'erreur' => ErreurMessage::PLAT_INDISPONIBLE->value];
        }
    }

    $commandeId = creerCommande($clientId);

    $montantTotal = 0;
    foreach ($panier as $ligne) {
        $plat = trouverPlatParId($ligne['plat_id']);
        ajouterLigneCommande($commandeId, $ligne['plat_id'], $ligne['quantite']);
        $montantTotal += $plat['prix'] * $ligne['quantite'];
    }

    // RG3 : calculer le montant total
    mettreAJourMontantTotal($commandeId, $montantTotal);

    // RG4 : la commande est enregistrée avec le statut "En attente" (par défaut à la création)

    return ['succes' => true, 'commande_id' => $commandeId, 'montant_total' => $montantTotal];
}

/**
 * Scénario 3 : "Valider une Commande entrante"
 */
function validerCommande(int $commandeId): array
{
    $commande = trouverCommandeParId($commandeId);

    if (!$commande) {
        return ['succes' => false, 'erreur' => ErreurMessage::COMMANDE_INTROUVABLE->value];
    }

    if ($commande['statut'] !== StatutCommande::PAYEE->value) {
        return ['succes' => false, 'erreur' => ErreurMessage::COMMANDE_STATUT_INVALIDE->value];
    }

    mettreAJourStatutCommande($commandeId, StatutCommande::EN_PREPARATION->value);

    // RG4 : notifier le client
    notifierClient($commande['client_id'], "Votre commande #{$commandeId} est en préparation.");

    return ['succes' => true];
}

/**
 * Scénario 4 : "Assigner un Livreur"
 */
function assignerLivreur(int $commandeId, int $livreurId): array
{
    $commande = trouverCommandeParId($commandeId);
    if (!$commande) {
        return ['succes' => false, 'erreur' => ErreurMessage::COMMANDE_INTROUVABLE->value];
    }

    $livreursDisponibles = trouverLivreursDisponibles();
    $livreurValide = array_filter($livreursDisponibles, fn($l) => $l['id'] == $livreurId);

    if (empty($livreurValide)) {
        return ['succes' => false, 'erreur' => ErreurMessage::LIVREUR_INDISPONIBLE->value];
    }

    assignerLivreurCommande($commandeId, $livreurId);
    mettreAJourStatutCommande($commandeId, StatutCommande::EN_LIVRAISON->value);
    mettreAJourStatutLivreur($livreurId, StatutLivreur::OCCUPE->value);

    notifierLivreur($livreurId, "Nouvelle livraison assignée : commande #{$commandeId}.");

    return ['succes' => true];
}

function notifierClient(int $clientId, string $message): void
{
    error_log("Notification client #{$clientId} : {$message}");
}

function notifierLivreur(int $livreurId, string $message): void
{
    error_log("Notification livreur #{$livreurId} : {$message}");
}