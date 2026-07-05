<?php

require_once __DIR__ . '/../config/database.php';

function enregistrerPaiement(int $commandeId, float $montant, string $statutTransaction, string $numeroRecu): int
{
    $pdo = getConnexionDB();
    $stmt = $pdo->prepare(
        "INSERT INTO paiements (commande_id, montant, statut_transaction, numero_recu)
         VALUES (:commande_id, :montant, :statut_transaction, :numero_recu)"
    );
    $stmt->execute([
        'commande_id' => $commandeId,
        'montant' => $montant,
        'statut_transaction' => $statutTransaction,
        'numero_recu' => $numeroRecu,
    ]);
    return (int) $pdo->lastInsertId();
}