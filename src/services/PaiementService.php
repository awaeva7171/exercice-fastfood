<?php

require_once __DIR__ . '/../repositories/CommandeRepository.php';
require_once __DIR__ . '/../repositories/PaiementRepository.php';
require_once __DIR__ . '/../enums/StatutCommande.php';
require_once __DIR__ . '/../enums/ErreurMessage.php';

function payerCommande(int $commandeId, array $infosCarte): array
{
    $commande = trouverCommandeParId($commandeId);

    if (!$commande) {
        return ['succes' => false, 'erreur' => ErreurMessage::COMMANDE_INTROUVABLE->value];
    }

    if ($commande['statut'] !== StatutCommande::EN_ATTENTE->value) {
        return ['succes' => false, 'erreur' => ErreurMessage::COMMANDE_STATUT_INVALIDE->value];
    }

    // RG2 + RG3 : transmission au système bancaire et validation de la transaction
    $resultatBancaire = transmettreAuSystemeBancaire($infosCarte, $commande['montant_total']);

    if (!$resultatBancaire['succes']) {
        return ['succes' => false, 'erreur' => ErreurMessage::PAIEMENT_REFUSE->value];
    }

    // RG4 : mise à jour du statut + génération du reçu
    mettreAJourStatutCommande($commandeId, StatutCommande::PAYEE->value);
    $numeroRecu = genererNumeroRecu($commandeId);
    enregistrerPaiement($commandeId, $commande['montant_total'], 'Validée', $numeroRecu);

    return ['succes' => true, 'numero_recu' => $numeroRecu];
}

/**
 * Simule l'appel au système bancaire externe.
 * À remplacer par un vrai appel API (Stripe, PayDunya...) plus tard.
 */
function transmettreAuSystemeBancaire(array $infosCarte, float $montant): array
{
    return ['succes' => true, 'reference' => uniqid('TXN_')];
}

function genererNumeroRecu(int $commandeId): string
{
    return 'RECU-' . str_pad((string) $commandeId, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd');
}