<?php

require_once __DIR__ . '/../services/PlatService.php';
require_once __DIR__ . '/../services/CommandeService.php';
require_once __DIR__ . '/../repositories/CommandeRepository.php';
require_once __DIR__ . '/../repositories/LivreurRepository.php';
require_once __DIR__ . '/../enums/StatutCommande.php';

function afficherDashboard(): void
{
    $commandesEnAttente = trouverCommandesParStatut(StatutCommande::PAYEE->value);
    require __DIR__ . '/../../views/gerant/dashboard.php';
}

function traiterAjoutPlat(): void
{
    $nom = $_POST['nom'] ?? '';
    $prix = (float) ($_POST['prix'] ?? 0);
    $description = $_POST['description'] ?? '';

    $resultat = ajouterPlatAuCatalogue($nom, $prix, $description);
    header('Location: /gerant/dashboard');
}

function traiterValidationCommande(): void
{
    $commandeId = (int) ($_POST['commande_id'] ?? 0);
    validerCommande($commandeId);
    header('Location: /gerant/dashboard');
}

function afficherAssignationLivreur(): void
{
    $commandeId = (int) ($_GET['id'] ?? 0);
    $livreursDisponibles = trouverLivreursDisponibles();
    require __DIR__ . '/../../views/gerant/assigner_livreur.php';
}

function traiterAssignationLivreur(): void
{
    $commandeId = (int) ($_POST['commande_id'] ?? 0);
    $livreurId = (int) ($_POST['livreur_id'] ?? 0);

    $resultat = assignerLivreur($commandeId, $livreurId);
    header('Location: /gerant/dashboard');
}