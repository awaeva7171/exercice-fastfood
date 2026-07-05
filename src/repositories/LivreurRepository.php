<?php

require_once __DIR__ . '/../config/database.php';

function trouverLivreursDisponibles(): array
{
    $pdo = getConnexionDB();
    $stmt = $pdo->prepare("SELECT * FROM livreurs WHERE statut_disponibilite = 'Disponible'");
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

function mettreAJourStatutLivreur(int $livreurId, string $statut): void
{
    $pdo = getConnexionDB();
    $stmt = $pdo->prepare("UPDATE livreurs SET statut_disponibilite = :statut WHERE id = :id");
    $stmt->execute(['statut' => $statut, 'id' => $livreurId]);
}